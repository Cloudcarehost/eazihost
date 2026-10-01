<?php
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('resources/views'));

$targetClass = 'inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary shadow-sm';

$patterns = [
    // Variation 1
    '/inline-flex items-center gap-2 px-3 py-1 rounded-md bg-blue-900\/[0-9]+ text-blue-[0-9]+ font-bold text-(?:xs|sm) tracking-wider uppercase border border-blue-[0-9]+\/[0-9]+/',
    // Variation 2 (white/10)
    '/inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white\/10 border border-white\/15/',
    // Variation 3 (slate-50)
    '/inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-50 border border-slate-200/',
    // Variation 4 (sky-100)
    '/inline-flex items-center gap-2 px-4 py-2 rounded-full bg-sky-100 text-sky-700 font-bold text-sm(?: border border-sky-200 shadow-sm)?/',
    // Variation 5 (mb-4 or mb-6 preserved if they exist)
    '/inline-flex items-center gap-2 px-3 py-1\.5 rounded-full bg-sky-50 text-sky-700 text-xs font-bold/',
];

foreach($files as $file) {
    if(preg_match('/\.blade\.php$/', $file)) {
        $original = file_get_contents($file);
        $content = $original;
        
        foreach($patterns as $pattern) {
            $content = preg_replace_callback($pattern, function($matches) use ($targetClass) {
                return $targetClass;
            }, $content);
        }
        
        // Also handle the case where "mb-4" or "mb-6" is present at the end of the class string
        $content = preg_replace('/' . preg_quote($targetClass, '/') . ' (mb-[0-9]+)/', $targetClass . ' $1', $content);
        
        // Ensure we don't accidentally wipe out mb-4 if the old class had it but our regex didn't capture it
        $content = preg_replace_callback('/class="([^"]*inline-flex items-center gap-[^"]*)"/', function($matches) use ($targetClass) {
            $class = $matches[1];
            // If this class string was just replaced but we missed the mb-4/mb-6 because it was outside the pattern match
            if (strpos($class, $targetClass) !== false && strpos($class, 'mb-') !== false) {
                preg_match('/mb-[0-9]+/', $class, $mbMatches);
                if (isset($mbMatches[0])) {
                    return 'class="' . $targetClass . ' ' . $mbMatches[0] . '"';
                }
            }
            return $matches[0];
        }, $content);

        if ($content !== $original) {
            file_put_contents($file, $content);
            echo "Updated: $file\n";
        }
    }
}
