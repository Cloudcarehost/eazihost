<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\ContentMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Masterminds\HTML5;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class ContentEditorService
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
            ->allowElement('blockquote', ['data-callout'])
            ->allowElement('iframe', ['src', 'title', 'loading', 'allow', 'allowfullscreen', 'referrerpolicy', 'data-video-embed'])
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
    public function prepare(Blog $content, string $html, array $uploads = []): string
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
                    $content,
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
                    $content,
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
            } elseif ($this->isReusableContentMediaPath($source) && ! $this->isManagedContentPath($content, $source)) {
                $media = $this->copyExistingMedia($content, $source, $image->getAttribute('alt'), $image->getAttribute('data-caption'));

                if ($media === null) {
                    $image->parentNode?->removeChild($image);
                    continue;
                }

                $image->setAttribute('src', '/'.$media->path);
                $image->setAttribute('loading', 'lazy');
            }
        }

        foreach (iterator_to_array($xpath->query('//body//iframe') ?: []) as $iframe) {
            if (! $this->isApprovedVideoUrl($iframe->getAttribute('src'))) {
                $iframe->parentNode?->removeChild($iframe);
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

    public function cleanupUnusedMedia(Blog $content): void
    {
        $this->removeUnreferencedMedia($content, (string) $content->content);
    }

    public function cleanupUntrackedFiles(Blog $content): void
    {
        $directory = $this->contentDirectory($content);
        if (! File::isDirectory($directory)) {
            return;
        }

        $tracked = $content->media()->pluck('filename')->all();
        if ($content->thumbnail && str_starts_with($content->thumbnail, $this->relativeDirectory($content).'/')) {
            $tracked[] = basename($content->thumbnail);
        }

        foreach (File::files($directory) as $file) {
            if (! in_array($file->getFilename(), $tracked, true)) {
                File::delete($file->getPathname());
            }
        }
    }

    public function storeThumbnail(Blog $content, UploadedFile $image): string
    {
        $previousThumbnail = $content->thumbnail;
        $directory = $this->contentDirectory($content);
        File::ensureDirectoryExists($directory, 0755, true);

        $extension = $this->extensionForMime((string) $image->getMimeType());
        $filename = $content->id.'.'.$extension;
        $relativePath = $this->relativePath($content, $filename);

        foreach (File::files($directory) as $existingFile) {
            if (pathinfo($existingFile->getFilename(), PATHINFO_FILENAME) === (string) $content->id) {
                File::delete($existingFile->getPathname());
            }
        }

        $image->move($directory, $filename);

        if ($previousThumbnail
            && $previousThumbnail !== $relativePath
            && $this->isDeletableThumbnailPath($content, $previousThumbnail)) {
            File::delete(public_path($this->normalizeRelativePath($previousThumbnail)));
        }

        return $relativePath;
    }

    public function deleteContentFiles(Blog $content): void
    {
        if ($content->thumbnail && $this->isDeletableThumbnailPath($content, $content->thumbnail)) {
            File::delete(public_path($this->normalizeRelativePath($content->thumbnail)));
        }

        $directory = $this->contentDirectory($content);
        if (File::isDirectory($directory)) {
            File::deleteDirectory($directory);
        }
    }

    private function storeUploadedImage(Blog $content, UploadedFile $image, ?string $alt, ?string $caption)
    {
        $extension = $this->extensionForMime((string) $image->getMimeType());
        $filename = 'inline-'.Str::uuid().'.'.$extension;
        $directory = $this->contentDirectory($content);
        File::ensureDirectoryExists($directory, 0755, true);

        $size = $image->getSize();
        $dimensions = @getimagesize($image->getPathname()) ?: [];
        $originalName = $image->getClientOriginalName();
        $mimeType = (string) $image->getMimeType();
        $image->move($directory, $filename);

        return $content->media()->create([
            'uploaded_by' => auth()->id(),
            'path' => $this->relativePath($content, $filename),
            'filename' => $filename,
            'original_name' => Str::substr($originalName, 0, 255),
            'mime_type' => $mimeType,
            'size' => $size,
            'width' => $dimensions[0] ?? null,
            'height' => $dimensions[1] ?? null,
            'alt_text' => $alt ? Str::substr($alt, 0, 255) : null,
            'caption' => $caption ?: null,
        ]);
    }

    private function storeDataImage(Blog $content, string $source, ?string $alt, ?string $caption)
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
        $directory = $this->contentDirectory($content);
        File::ensureDirectoryExists($directory, 0755, true);
        File::put($directory.DIRECTORY_SEPARATOR.$filename, $contents);

        return $content->media()->create([
            'uploaded_by' => auth()->id(),
            'path' => $this->relativePath($content, $filename),
            'filename' => $filename,
            'original_name' => $filename,
            'mime_type' => $matches[1],
            'size' => strlen($contents),
            'width' => $imageInfo[0] ?? null,
            'height' => $imageInfo[1] ?? null,
            'alt_text' => $alt ? Str::substr($alt, 0, 255) : null,
            'caption' => $caption ?: null,
        ]);
    }

    private function copyExistingMedia(Blog $content, string $source, ?string $alt, ?string $caption): ?ContentMedia
    {
        $path = $this->normalizeRelativePath($source);
        $existing = ContentMedia::where('path', $path)->first();
        $sourcePath = public_path($path);

        if (! $existing || ! File::isFile($sourcePath)) {
            return null;
        }

        $extension = pathinfo($existing->filename, PATHINFO_EXTENSION) ?: $this->extensionForMime($existing->mime_type);
        $filename = 'inline-'.Str::uuid().'.'.$extension;
        $directory = $this->contentDirectory($content);
        File::ensureDirectoryExists($directory, 0755, true);
        File::copy($sourcePath, $directory.DIRECTORY_SEPARATOR.$filename);

        return $content->media()->create([
            'uploaded_by' => auth()->id(),
            'path' => $this->relativePath($content, $filename),
            'filename' => $filename,
            'original_name' => $existing->original_name,
            'mime_type' => $existing->mime_type,
            'size' => $existing->size,
            'width' => $existing->width,
            'height' => $existing->height,
            'alt_text' => $alt ? Str::substr($alt, 0, 255) : $existing->alt_text,
            'caption' => $caption ?: $existing->caption,
        ]);
    }

    private function removeUnreferencedMedia(Blog $content, string $html): void
    {
        foreach ($content->media()->get() as $media) {
            if (str_contains($html, $media->path)) {
                continue;
            }

            if ($this->isManagedContentPath($content, $media->path)) {
                File::delete(public_path($this->normalizeRelativePath($media->path)));
            }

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

    private function contentDirectory(Blog $content): string
    {
        return public_path($this->relativeDirectory($content));
    }

    private function relativeDirectory(Blog $content): string
    {
        return 'images/'.$this->contentType($content).'/'.$content->id;
    }

    private function relativePath(Blog $content, string $filename): string
    {
        return $this->relativeDirectory($content).'/'.$filename;
    }

    private function contentType(Blog $content): string
    {
        return $content->type === 'kb' ? 'kb' : 'blog';
    }

    private function isDeletableThumbnailPath(Blog $content, string $path): bool
    {
        if ($this->isManagedContentPath($content, $path)) {
            return true;
        }

        $legacyPathPattern = '#^images/blog/'.preg_quote((string) $content->id, '#').'\.(?:jpe?g|png|webp)$#i';

        return preg_match($legacyPathPattern, $this->normalizeRelativePath($path)) === 1;
    }

    private function isManagedContentPath(Blog $content, string $path): bool
    {
        $normalizedPath = $this->normalizeRelativePath($path);

        return ! in_array('..', explode('/', $normalizedPath), true)
            && str_starts_with($normalizedPath, $this->relativeDirectory($content).'/');
    }

    private function isReusableContentMediaPath(string $path): bool
    {
        $normalizedPath = $this->normalizeRelativePath($path);

        return ! in_array('..', explode('/', $normalizedPath), true)
            && preg_match('#^images/(?:blog|kb)/\d+/#', $normalizedPath) === 1;
    }

    private function isApprovedVideoUrl(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return in_array($host, ['www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'player.vimeo.com'], true);
    }

    private function normalizeRelativePath(string $path): string
    {
        return ltrim(str_replace('\\', '/', $path), '/');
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
