<?php
$file = 'resources/views/hosting/vps.blade.php';
$content = file_get_contents($file);

// Secure Server Isolation
$search1 = '<img src="{{ asset(\'images/Secure Server Isolation.webp\') }}" alt="Secure Server Isolation" class="max-w-[65%] h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500">';
$replace1 = '<img src="{{ asset(\'images/Secure Server Isolation.webp\') }}" alt="Secure Server Isolation" class="max-w-[50%] h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500">';

$content = str_replace($search1, $replace1, $content, $count1);

file_put_contents($file, $content);
echo "Replaced 1: $count1\n";
