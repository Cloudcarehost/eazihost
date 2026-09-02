<?php

namespace App\Services;

use App\Models\Blog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Masterminds\HTML5;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class BlogContentService
{
    private const MAX_INLINE_IMAGE_BYTES = 5 * 1024 * 1024;

    private HtmlSanitizer $sanitizer;

    public function __construct()
    {
        $config = (new HtmlSanitizerConfig())
            ->allowSafeElements()
            ->allowElement('a', ['href', 'title', 'target', 'rel'])
            ->allowElement('img', ['src', 'alt', 'title', 'width', 'height', 'loading'])
            ->allowElement('figure', ['data-blog-image'])
            ->allowElement('figcaption')
            ->allowElement('p', ['data-text-align'])
            ->allowElement('h2', ['data-text-align'])
            ->allowElement('h3', ['data-text-align'])
            ->allowElement('h4', ['data-text-align'])
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->allowMediaSchemes(['http', 'https'])
            ->withMaxInputLength(2_000_000);

        $this->sanitizer = new HtmlSanitizer($config);
    }

    /**
     * Replace temporary editor image references, store their files, and sanitize the HTML.
     *
     * @param  array<string, UploadedFile>  $uploads
     */
    public function prepare(Blog $blog, string $html, array $uploads = []): string
    {
        $document = $this->loadDocument($html);
        $xpath = new \DOMXPath($document);
        $images = iterator_to_array($xpath->query('//body//img') ?: []);

        foreach ($images as $image) {
            $uploadId = $image->getAttribute('data-upload-id');

            if ($uploadId !== '') {
                $upload = $uploads[$uploadId] ?? null;

                if (! $upload instanceof UploadedFile || ! $upload->isValid()) {
                    $image->parentNode?->removeChild($image);
                    continue;
                }

                $media = $this->storeUploadedImage(
                    $blog,
                    $upload,
                    $image->getAttribute('alt'),
                    $image->getAttribute('data-caption')
                );

                $image->setAttribute('src', '/'.$media->path);
                $image->removeAttribute('data-upload-id');
                $image->setAttribute('loading', 'lazy');
                continue;
            }

            $source = $image->getAttribute('src');
            if (str_starts_with($source, 'data:image/')) {
                $media = $this->storeDataImage(
                    $blog,
                    $source,
                    $image->getAttribute('alt'),
                    $image->getAttribute('data-caption')
                );

                if ($media === null) {
                    $image->parentNode?->removeChild($image);
                    continue;
                }

                $image->setAttribute('src', '/'.$media->path);
                $image->setAttribute('loading', 'lazy');
            } elseif (str_starts_with($source, 'blob:')) {
                $image->parentNode?->removeChild($image);
            }
        }

        $captionedImages = iterator_to_array($xpath->query('//body//img[@data-caption]') ?: []);
        foreach ($captionedImages as $image) {
            $caption = trim($image->getAttribute('data-caption'));
            $image->removeAttribute('data-caption');
            if ($caption === '' || ! $image->parentNode) {
                continue;
            }

            $figure = $document->createElement('figure');
            $figure->setAttribute('data-blog-image', '');
            $figcaption = $document->createElement('figcaption');
            $figcaption->appendChild($document->createTextNode($caption));
            $image->parentNode->replaceChild($figure, $image);
            $figure->appendChild($image);
            $figure->appendChild($figcaption);
        }

        $processedHtml = $this->bodyHtml($document);
        $sanitizedHtml = $this->sanitizer->sanitize($processedHtml);

        return $sanitizedHtml;
    }

    public function cleanupUnusedMedia(Blog $blog): void
    {
        $this->removeUnreferencedMedia($blog, (string) $blog->content);
    }

    public function cleanupUntrackedFiles(Blog $blog): void
    {
        $directory = $this->blogDirectory($blog);
        if (! File::isDirectory($directory)) {
            return;
        }

        $tracked = $blog->media()->pluck('filename')->all();
        if ($blog->thumbnail && str_starts_with($blog->thumbnail, 'images/blog/'.$blog->id.'/')) {
            $tracked[] = basename($blog->thumbnail);
        }

        foreach (File::files($directory) as $file) {
            if (! in_array($file->getFilename(), $tracked, true)) {
                File::delete($file->getPathname());
            }
        }
    }

    public function storeThumbnail(Blog $blog, UploadedFile $image): string
    {
        $directory = $this->blogDirectory($blog);
        File::ensureDirectoryExists($directory, 0755, true);

        $extension = $this->extensionForMime((string) $image->getMimeType());
        $filename = $blog->id.'.'.$extension;
        $relativePath = 'images/blog/'.$blog->id.'/'.$filename;

        foreach (File::files($directory) as $existingFile) {
            if (pathinfo($existingFile->getFilename(), PATHINFO_FILENAME) === (string) $blog->id) {
                File::delete($existingFile->getPathname());
            }
        }

        $image->move($directory, $filename);

        return $relativePath;
    }

    public function deleteBlogFiles(Blog $blog): void
    {
        if ($blog->thumbnail) {
            File::delete(public_path($blog->thumbnail));
        }

        $directory = $this->blogDirectory($blog);
        if (File::isDirectory($directory)) {
            File::deleteDirectory($directory);
        }
    }

    private function storeUploadedImage(Blog $blog, UploadedFile $image, ?string $alt, ?string $caption)
    {
        $extension = $this->extensionForMime((string) $image->getMimeType());
        $filename = 'inline-'.Str::uuid().'.'.$extension;
        $directory = $this->blogDirectory($blog);
        File::ensureDirectoryExists($directory, 0755, true);

        $size = $image->getSize();
        $originalName = $image->getClientOriginalName();
        $mimeType = (string) $image->getMimeType();
        $image->move($directory, $filename);

        return $blog->media()->create([
            'uploaded_by' => auth()->id(),
            'path' => 'images/blog/'.$blog->id.'/'.$filename,
            'filename' => $filename,
            'original_name' => Str::substr($originalName, 0, 255),
            'mime_type' => $mimeType,
            'size' => $size,
            'alt_text' => $alt ? Str::substr($alt, 0, 255) : null,
            'caption' => $caption ?: null,
        ]);
    }

    private function storeDataImage(Blog $blog, string $source, ?string $alt, ?string $caption)
    {
        if (! preg_match('#^data:(image/(?:jpeg|png|webp));base64,([A-Za-z0-9+/=\r\n]+)$#', $source, $matches)) {
            return null;
        }

        $contents = base64_decode($matches[2], true);
        if ($contents === false || strlen($contents) > self::MAX_INLINE_IMAGE_BYTES) {
            return null;
        }

        $imageInfo = @getimagesizefromstring($contents);
        if ($imageInfo === false || ($imageInfo['mime'] ?? null) !== $matches[1]) {
            return null;
        }

        $extension = $this->extensionForMime($matches[1]);
        $filename = 'inline-'.Str::uuid().'.'.$extension;
        $directory = $this->blogDirectory($blog);
        File::ensureDirectoryExists($directory, 0755, true);
        File::put($directory.DIRECTORY_SEPARATOR.$filename, $contents);

        return $blog->media()->create([
            'uploaded_by' => auth()->id(),
            'path' => 'images/blog/'.$blog->id.'/'.$filename,
            'filename' => $filename,
            'original_name' => $filename,
            'mime_type' => $matches[1],
            'size' => strlen($contents),
            'alt_text' => $alt ? Str::substr($alt, 0, 255) : null,
            'caption' => $caption ?: null,
        ]);
    }

    private function removeUnreferencedMedia(Blog $blog, string $html): void
    {
        foreach ($blog->media()->get() as $media) {
            if (str_contains($html, $media->path)) {
                continue;
            }

            File::delete(public_path($media->path));
            $media->delete();
        }
    }

    private function loadDocument(string $html): \DOMDocument
    {
        $parser = new HTML5(['disable_html_ns' => true]);

        return $parser->loadHTML('<!DOCTYPE html><html><body>'.$html.'</body></html>');
    }

    private function bodyHtml(\DOMDocument $document): string
    {
        $body = $document->getElementsByTagName('body')->item(0);
        if (! $body) {
            return '';
        }

        $html = '';
        foreach ($body->childNodes as $child) {
            $html .= $document->saveHTML($child);
        }

        return $html;
    }

    private function blogDirectory(Blog $blog): string
    {
        return public_path('images/blog/'.$blog->id);
    }

    private function extensionForMime(string $mimeType): string
    {
        return match ($mimeType) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => throw new \InvalidArgumentException('Unsupported image type.'),
        };
    }
}
