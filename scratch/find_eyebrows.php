<?php
$dir = new RecursiveDirectoryIterator('resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/.*\.blade\.php$/', RegexIterator::GET_MATCH);
foreach($files as $file) {
    $content = file_get_contents($file[0]);
    if (preg_match_all('/class="([^"]*inline-flex[^"]*(?:uppercase|tracking-wider)[^"]*)"/', $content, $matches)) {
        foreach($matches[1] as $match) {
            echo $file[0] . ": " . $match . "\n";
        }
    }
}
