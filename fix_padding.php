<?php
$f = "resources/views/user/home.blade.php";
$c = file_get_contents($f);

// Remove the padding-right classes that were used to avoid illustrations.
// Examples: pr-0 sm:pr-28 md:pr-32 lg:pr-36, pr-0 sm:pr-24

$c = preg_replace("/pr-0\s+(sm:pr-[0-9]+)?\s+(md:pr-[0-9]+)?\s+(lg:pr-[0-9]+)?/", "", $c);
$c = str_replace("  ", " ", $c); // cleanup extra spaces

file_put_contents($f, $c);
echo "Padding fixed.\n";

