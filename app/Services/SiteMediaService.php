<?php

namespace App\Services;

use App\Models\SiteMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SiteMediaService
{
    private const DIRECTORY = 'site-media';

    public function __construct(private readonly SiteMediaRegistry $registry) {}

    public function registeredModel(string $mediaKey): SiteMedia
    {
        if (!Schema::hasTable('site_media')) {
            throw new \RuntimeException('The site_media table is missing. Run php artisan migrate first.');
        }

        $definition = $this->registry->get($mediaKey);
        $media = SiteMedia::query()->firstOrNew(['media_key' => $mediaKey]);
        $media->fill($this->registryAttributes($definition));

        if (!$media->exists || trim((string) $media->alt_text) === '') {
            $media->alt_text = $definition['default_alt'];
        }

        $media->save();
        $this->forget($mediaKey);

        return $media;
    }

    public function syncRegistry(): int
    {
        $synced = 0;

        foreach ($this->registry->all()->keys() as $mediaKey) {
            $this->registeredModel($mediaKey);
            $synced++;
        }

        return $synced;
    }

    /** @return array<string, mixed> */
    public function registeredPayload(SiteMedia $media): array
    {
        return $this->payload($media, $this->registry->get($media->media_key));
    }

    /** @return Collection<int, array<string, mixed>> */
    public function catalog(): Collection
    {
        $records = Schema::hasTable('site_media')
            ? SiteMedia::query()->get()->keyBy('media_key')
            : collect();

        $registered = $this->registry->all()->map(function (array $definition, string $mediaKey) use ($records): array {
            return $this->payload($records->get($mediaKey), $definition);
        })->values();

        // Keep older database-only records visible until they are either added
        // to the registry or deliberately removed by a developer.
        $legacy = $records
            ->reject(fn (SiteMedia $media): bool => $this->registry->has($media->media_key))
            ->map(fn (SiteMedia $media): array => $this->payload($media, [
                'media_key' => $media->media_key,
                'page_key' => $media->page_key,
                'page_label' => $media->page_label ?: str($media->page_key)->replace('-', ' ')->title()->toString(),
                'section_key' => $media->section_key,
                'section_label' => $media->section_label ?: str($media->section_key)->replace('-', ' ')->title()->toString(),
                'slot_key' => $media->slot_key,
                'label' => $media->label,
                'description' => $media->description,
                'asset_type' => $media->asset_type,
                'disk' => $media->disk,
                'fallback_path' => $media->fallback_path,
                'default_alt' => $media->alt_text ?: '',
                'page_url' => $media->page_url,
                'anchor' => $media->anchor,
                'recommended_width' => $media->recommended_width,
                'recommended_height' => $media->recommended_height,
                'sort_order' => $media->sort_order,
            ]))
            ->values();

        return $registered->concat($legacy)->sortBy([
            ['sort_order', 'asc'],
            ['page_label', 'asc'],
            ['section_label', 'asc'],
        ])->values();
    }

    /** @return Collection<int, array<string, mixed>> */
    public function groupedCatalog(): Collection
    {
        return $this->catalog()
            ->groupBy('page_key')
            ->map(function (Collection $pageItems): array {
                $first = $pageItems->first();

                return [
                    'page_key' => $first['page_key'],
                    'page_label' => $first['page_label'],
                    'page_url' => $first['page_url'],
                    'sections' => $pageItems->groupBy('section_key')->map(function (Collection $sectionItems): array {
                        $section = $sectionItems->first();

                        return [
                            'section_key' => $section['section_key'],
                            'section_label' => $section['section_label'],
                            'anchor' => $section['anchor'],
                            'media' => $sectionItems->values(),
                        ];
                    })->values(),
                ];
            })
            ->values();
    }

    public function replace(
        SiteMedia $media,
        UploadedFile $image,
        ?string $altText,
        ?int $userId
    ): SiteMedia {
        $dimensions = @getimagesize($image->getPathname());

        if ($dimensions === false || ($dimensions['mime'] ?? null) !== 'image/webp') {
            throw new \InvalidArgumentException('The uploaded file is not a valid WebP image.');
        }

        $directory = self::DIRECTORY.'/'.$media->page_key.'/'.$media->section_key;
        $filename = Str::slug($media->slot_key).'-'.Str::uuid().'.webp';
        $path = $image->storeAs($directory, $filename, 'public');

        if (!is_string($path) || $path === '') {
            throw new \RuntimeException('The image could not be stored.');
        }

        $oldPath = null;
        $oldDisk = 'public';

        try {
            DB::transaction(function () use (
                $media,
                $image,
                $altText,
                $userId,
                $dimensions,
                $path,
                &$oldPath,
                &$oldDisk
            ): void {
                $stored = SiteMedia::query()->lockForUpdate()->findOrFail($media->id);
                $oldPath = $stored->path;
                $oldDisk = $stored->disk ?: 'public';
                $stored->update([
                    'disk' => 'public',
                    'path' => $path,
                    'original_name' => Str::limit($image->getClientOriginalName(), 255, ''),
                    'mime_type' => 'image/webp',
                    'size' => $image->getSize(),
                    'width' => (int) $dimensions[0],
                    'height' => (int) $dimensions[1],
                    'alt_text' => trim((string) $altText) !== ''
                        ? Str::limit(trim((string) $altText), 255, '')
                        : $stored->alt_text,
                    'uploaded_by' => $userId,
                    'is_active' => true,
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($path);
            throw $exception;
        }

        if ($this->isManagedPath($oldPath) && $oldPath !== $path) {
            Storage::disk($oldDisk)->delete($oldPath);
        }

        $this->forget($media->media_key);

        return $media->fresh();
    }

    public function reset(SiteMedia $media): SiteMedia
    {
        $oldPath = null;
        $oldDisk = 'public';

        DB::transaction(function () use ($media, &$oldPath, &$oldDisk): void {
            $stored = SiteMedia::query()->lockForUpdate()->findOrFail($media->id);
            $oldPath = $stored->path;
            $oldDisk = $stored->disk ?: 'public';
            $stored->update([
                'path' => null,
                'original_name' => null,
                'mime_type' => null,
                'size' => null,
                'width' => null,
                'height' => null,
                'uploaded_by' => null,
            ]);
        });

        if ($this->isManagedPath($oldPath)) {
            Storage::disk($oldDisk)->delete($oldPath);
        }

        $this->forget($media->media_key);

        return $media->fresh();
    }

    public function url(string $mediaKey, ?string $fallbackPath = null): ?string
    {
        $fallbackPath ??= $this->registry->find($mediaKey)['fallback_path'] ?? null;

        if (!Schema::hasTable('site_media')) {
            return $this->publicUrl($fallbackPath);
        }

        return Cache::rememberForever('site_media.url.v2.'.$mediaKey, function () use ($mediaKey, $fallbackPath) {
            $media = $this->cachedRecord($mediaKey);
            $disk = $media['disk'] ?? 'public';

            if (($media['is_active'] ?? false) && ($media['path'] ?? null)
                && Storage::disk($disk ?: 'public')->exists($media['path'])) {
                // Serve managed overrides through the application. Some Hestia
                // deployments do not preserve Laravel's public/storage symlink,
                // even though the upload itself succeeds in storage/app/public.
                return ($disk ?: 'public') === 'public'
                    ? $this->managedUrl($media['path'])
                    : Storage::disk($disk)->url($media['path']);
            }

            $fallback = ($media['fallback_path'] ?? null) ?: $fallbackPath;

            return $this->publicUrl($fallback);
        });
    }

    /** @return array{url: ?string, alt_text: string, has_override: bool} */
    public function resolve(string $mediaKey, ?string $fallbackPath = null, string $fallbackAlt = ''): array
    {
        $definition = $this->registry->find($mediaKey);
        $fallbackPath ??= $definition['fallback_path'] ?? null;
        $fallbackAlt = trim($fallbackAlt) !== ''
            ? $fallbackAlt
            : (string) ($definition['default_alt'] ?? '');

        if (!Schema::hasTable('site_media')) {
            return [
                'url' => $this->publicUrl($fallbackPath),
                'alt_text' => $fallbackAlt,
                'has_override' => false,
            ];
        }

        $media = $this->cachedRecord($mediaKey);

        return [
            'url' => $this->url($mediaKey, $fallbackPath),
            'alt_text' => trim((string) (($media['alt_text'] ?? null) ?: $fallbackAlt)),
            'has_override' => (bool) (($media['is_active'] ?? false) && ($media['path'] ?? null)),
        ];
    }

    public function forget(string $mediaKey): void
    {
        Cache::forget('site_media.url.'.$mediaKey);
        Cache::forget('site_media.url.v2.'.$mediaKey);
        Cache::forget('site_media.record.'.$mediaKey);
    }

    private function isManagedPath(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        return !in_array('..', explode('/', $normalized), true)
            && str_starts_with($normalized, self::DIRECTORY.'/');
    }

    /** @param array<string, mixed> $definition
     *  @return array<string, mixed>
     */
    private function registryAttributes(array $definition): array
    {
        return [
            'page_key' => $definition['page_key'],
            'page_label' => $definition['page_label'],
            'section_key' => $definition['section_key'],
            'section_label' => $definition['section_label'],
            'slot_key' => $definition['slot_key'],
            'label' => $definition['label'],
            'description' => $definition['description'],
            'asset_type' => $definition['asset_type'],
            'disk' => $definition['disk'],
            'fallback_path' => $definition['fallback_path'],
            'page_url' => $definition['page_url'],
            'anchor' => $definition['anchor'],
            'recommended_width' => $definition['recommended_width'],
            'recommended_height' => $definition['recommended_height'],
            'is_active' => true,
            'sort_order' => $definition['sort_order'],
        ];
    }

    /** @param array<string, mixed> $definition
     *  @return array<string, mixed>
     */
    public function payload(?SiteMedia $media, array $definition): array
    {
        return [
            'id' => $media?->id,
            'media_key' => $definition['media_key'],
            'page_key' => $definition['page_key'],
            'page_label' => $definition['page_label'],
            'section_key' => $definition['section_key'],
            'section_label' => $definition['section_label'],
            'slot_key' => $definition['slot_key'],
            'label' => $definition['label'],
            'description' => $definition['description'],
            'asset_type' => $definition['asset_type'],
            'url' => $this->url($definition['media_key'], $definition['fallback_path']),
            'fallback_path' => $definition['fallback_path'],
            'page_url' => $definition['page_url'],
            'anchor' => $definition['anchor'],
            'recommended_width' => $definition['recommended_width'],
            'recommended_height' => $definition['recommended_height'],
            'has_override' => (bool) ($media?->is_active && $media?->path),
            'original_name' => $media?->original_name,
            'mime_type' => $media?->mime_type,
            'size' => $media?->size,
            'width' => $media?->width,
            'height' => $media?->height,
            'alt_text' => $media?->alt_text ?: $definition['default_alt'],
            'is_active' => $media?->is_active ?? true,
            'sort_order' => $definition['sort_order'],
            'is_registered' => $this->registry->has($definition['media_key']),
        ];
    }

    private function publicUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $path) === 1 || str_starts_with($path, '//')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    private function managedUrl(string $path): string
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        $encoded = implode('/', array_map('rawurlencode', explode('/', $normalized)));

        return '/site-media/'.$encoded;
    }

    /** @return array<string, mixed>|null */
    private function cachedRecord(string $mediaKey): ?array
    {
        $record = Cache::rememberForever('site_media.record.'.$mediaKey, function () use ($mediaKey): array {
            return SiteMedia::query()
                ->where('media_key', $mediaKey)
                ->first(['disk', 'path', 'fallback_path', 'alt_text', 'is_active'])
                ?->toArray() ?? ['_missing' => true];
        });

        return isset($record['_missing']) ? null : $record;
    }
}
