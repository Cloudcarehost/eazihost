<?php

namespace App\Console\Commands;

use App\Services\SiteMediaRegistry;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class AuditSiteMedia extends Command
{
    protected $signature = 'site-media:audit';

    protected $description = 'Audit registered media keys, template usage, and local fallback files';

    public function handle(SiteMediaRegistry $registry): int
    {
        try {
            $registered = $registry->all();
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $used = $this->findUsedKeys();
        $errors = 0;

        foreach ($used->diff($registered->keys()) as $mediaKey) {
            $this->error("Used but not registered: {$mediaKey}");
            $errors++;
        }

        foreach ($registered as $mediaKey => $definition) {
            $fallback = $definition['fallback_path'];

            if (!$fallback) {
                $this->error("No fallback configured: {$mediaKey}");
                $errors++;
                continue;
            }

            if (!$this->isRemote($fallback) && !File::exists(public_path(ltrim($fallback, '/')))) {
                $this->error("Fallback file missing for {$mediaKey}: {$fallback}");
                $errors++;
            }
        }

        foreach ($registered->keys()->diff($used) as $mediaKey) {
            $this->warn("Registered but no literal component/service usage found yet: {$mediaKey}");
        }

        $this->newLine();
        $this->line("Registered slots: {$registered->count()}");
        $this->line("Detected usages: {$used->count()}");

        if ($errors > 0) {
            $this->error("Audit failed with {$errors} error(s).");

            return self::FAILURE;
        }

        $this->info('Site media audit passed. Warnings do not block deployment.');

        return self::SUCCESS;
    }

    /** @return \Illuminate\Support\Collection<int, string> */
    private function findUsedKeys()
    {
        $keys = collect();
        $directories = [resource_path('views'), app_path()];
        $patterns = [
            '/media-key\s*=\s*["\']([^"\']+)["\']/',
            '/(?:siteMedia|siteMediaService|mediaService)?\s*->\s*resolve\(\s*["\']([^"\']+)["\']/',
            '/(?:siteMedia|siteMediaService|mediaService)?\s*->\s*url\(\s*["\']([^"\']+)["\']/',
        ];

        foreach ($directories as $directory) {
            foreach (File::allFiles($directory) as $file) {
                $contents = File::get($file->getPathname());

                foreach ($patterns as $pattern) {
                    preg_match_all($pattern, $contents, $matches);
                    $keys = $keys->concat($matches[1] ?? []);
                }
            }
        }

        return $keys
            ->filter(fn ($key): bool => is_string($key) && substr_count($key, '.') === 2)
            ->unique()
            ->sort()
            ->values();
    }

    private function isRemote(string $path): bool
    {
        return preg_match('/^https?:\/\//i', $path) === 1 || str_starts_with($path, '//');
    }
}
