<?php
$file = 'resources/views/hosting/vps.blade.php';
$content = file_get_contents($file);

// Secure Server Isolation
$search1 = '<img src="{{ asset(\'images/Secure Server Isolation.webp\') }}" alt="Secure Server Isolation" class="max-w-full h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500">';
$replace1 = '<img src="{{ asset(\'images/Secure Server Isolation.webp\') }}" alt="Secure Server Isolation" class="max-w-[65%] h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500">';

// Flexible OS
$search2 = '<img src="{{ asset(\'images/flexible OS.webp\') }}" alt="Flexible OS" class="max-w-full h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500">';
$replace2 = '<img src="{{ asset(\'images/flexible OS.webp\') }}" alt="Flexible OS" class="max-w-[65%] h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500">';

$content = str_replace($search1, $replace1, $content, $count1);
$content = str_replace($search2, $replace2, $content, $count2);

file_put_contents($file, $content);
echo "Replaced 1: $count1, Replaced 2: $count2\n";
