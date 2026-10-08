<?php
$f = "resources/views/user/home.blade.php";
$c = file_get_contents($f);

// We want to remove blocks like:
// <div class="bento-card-art ...">
//      <x-vector-illustration ... />
// </div>

$pattern = "/<div class=\"bento-card-art[^\"]*\">\s*<x-vector-illustration[^>]+>\s*<\/div>/s";
$c = preg_replace($pattern, "", $c);

file_put_contents($f, $c);
echo "Stripped art.\n";

