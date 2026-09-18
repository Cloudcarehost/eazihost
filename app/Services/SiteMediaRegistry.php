<?php

namespace App\Services;

use Illuminate\Support\Collection;
use InvalidArgumentException;

class SiteMediaRegistry
{
    /** @return Collection<string, array<string, mixed>> */
    public function all(): Collection
    {
        return collect(config('site-media.slots', []))
            ->mapWithKeys(function (array $definition, string $mediaKey): array {
                return [$mediaKey => $this->normalize($mediaKey, $definition)];
            })
            ->sortBy('sort_order');
    }

    /** @return array<string, mixed>|null */
    public function find(string $mediaKey): ?array
    {
        $definitions = config('site-media.slots', []);
        $definition = is_array($definitions) ? ($definitions[$mediaKey] ?? null) : null;

        return is_array($definition) ? $this->normalize($mediaKey, $definition) : null;
    }

    /** @return array<string, mixed> */
    public function get(string $mediaKey): array
    {
        return $this->find($mediaKey)
            ?? throw new InvalidArgumentException("The site media key [{$mediaKey}] is not registered.");
    }

    public function has(string $mediaKey): bool
    {
        return $this->find($mediaKey) !== null;
    }

    /** @param array<string, mixed> $definition
     *  @return array<string, mixed>
     */
    private function normalize(string $mediaKey, array $definition): array
    {
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*\.[a-z0-9]+(?:-[a-z0-9]+)*\.[a-z0-9]+(?:-[a-z0-9]+)*$/', $mediaKey)) {
            throw new InvalidArgumentException("Invalid site media key [{$mediaKey}]. Expected page.section.slot.");
        }

        [$pageKey, $sectionKey, $slotKey] = explode('.', $mediaKey, 3);

        return array_merge([
            'media_key' => $mediaKey,
            'page_key' => $pageKey,
            'page_label' => str($pageKey)->replace('-', ' ')->title()->toString(),
            'section_key' => $sectionKey,
            'section_label' => str($sectionKey)->replace('-', ' ')->title()->toString(),
            'slot_key' => $slotKey,
            'label' => str($mediaKey)->replace(['.', '-'], ' ')->title()->toString(),
            'description' => null,
            'asset_type' => 'image',
            'disk' => 'public',
            'fallback_path' => null,
            'default_alt' => '',
            'page_url' => null,
            'anchor' => $sectionKey,
            'recommended_width' => null,
            'recommended_height' => null,
            'sort_order' => 0,
        ], $definition, [
            'media_key' => $mediaKey,
            'page_key' => $pageKey,
            'section_key' => $sectionKey,
            'slot_key' => $slotKey,
        ]);
    }
}
