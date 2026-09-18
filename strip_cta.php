<?php
$f = "resources/views/user/home.blade.php";
$c = file_get_contents($f);

// We need to remove the CTA divs

$patterns = [
    "/\s*<div\s+class=\"font-bold[^>]+>\s*Explore Shared Plans\s*<i class=\"fas fa-arrow-right\"><\/i>\s*<\/div>/is",
    "/\s*<div\s+class=\"font-bold[^>]+>\s*Explore Cloud Hosting\s*<i class=\"fas fa-arrow-right\"><\/i>\s*<\/div>/is",
    "/\s*<div\s+class=\"font-bold[^>]+>\s*View Premium VPS\s*<i class=\"fas fa-arrow-right\"><\/i>\s*<\/div>/is"
];

foreach ($patterns as $pattern) {
    $c = preg_replace($pattern, "", $c);
}

file_put_contents($f, $c);
echo "Stripped CTAs.\n";

