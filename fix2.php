<?php
$f = "resources/views/user/home.blade.php";
$c = file_get_contents($f);
$c = preg_replace("/pr-0\s+sm:pr-[0-9]+(\s+md:pr-[0-9]+)?(\s+lg:pr-[0-9]+)?/", "", $c);
file_put_contents($f, $c);
echo "Fixed.\n";

