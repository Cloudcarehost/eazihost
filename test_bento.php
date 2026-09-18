<?php
$f = "resources/views/user/home.blade.php";
$c = file_get_contents($f);

// Grid cols
$c = str_replace("lg:grid-cols-4 gap-6 [grid-auto-rows:minmax(0,auto)]", "lg:grid-cols-3 gap-6", $c);

// Shared Hosting
$c = str_replace("col-span-1 md:col-span-2 md:row-span-2 lg:row-span-2", "col-span-1 md:col-span-2 lg:col-span-1", $c);
$c = str_replace("min-h-[280px] lg:min-h-full", "min-h-[280px]", $c);

// VPS Hosting
$c = str_replace("class=\"bento-card md:row-span-2 lg:row-span-2", "class=\"bento-card col-span-1", $c);
$c = str_replace("min-h-[260px] lg:min-h-full", "min-h-[260px]", $c);

// Dedicated Hosting
$c = str_replace("col-span-1 md:col-span-2 group relative", "col-span-1 md:col-span-2 lg:col-span-1 group relative", $c);

// Domain Registration
$c = str_replace("col-span-1 md:col-span-2 lg:col-span-1 group relative bg-teal-50/30", "col-span-1 md:col-span-2 lg:col-span-3 group relative bg-teal-50/30", $c);

file_put_contents($f, $c);
echo "Updated.\n";

