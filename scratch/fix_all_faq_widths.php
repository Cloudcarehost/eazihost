<?php
$dir = new RecursiveDirectoryIterator('resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/', RegexIterator::GET_MATCH);

$replacedCount = 0;
foreach ($files as $file) {
    $filePath = $file[0];
    $content = file_get_contents($filePath);
    $original = $content;

    // Replace the problematic container classes
    $content = str_replace('<div class="container max-w-screen-md mx-auto px-4">', '<div class="max-w-3xl mx-auto px-4">', $content);
    $content = str_replace('<div class="container max-w-screen-md mx-auto px-4 relative z-10">', '<div class="max-w-3xl mx-auto px-4 relative z-10">', $content);

    if ($content !== $original) {
        file_put_contents($filePath, $content);
        echo "Updated $filePath\n";
        $replacedCount++;
    }
}
echo "Total files updated: $replacedCount\n";
