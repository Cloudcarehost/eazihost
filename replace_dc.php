<?php
$dir = new RecursiveDirectoryIterator("resources/views");
$iter = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($iter, "/^.+\.blade\.php$/i", RecursiveRegexIterator::GET_MATCH);

$count = 0;
foreach ($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    if (strpos($content, "datacentre.png") !== false) {
        $content = str_replace("datacentre.png", "cloudcarehost DC.jpeg", $content);
        file_put_contents($path, $content);
        echo "Updated $path\n";
        $count++;
    }
}
echo "Total files updated: $count\n";

