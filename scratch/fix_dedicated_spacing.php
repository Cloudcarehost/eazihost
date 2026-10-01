<?php
$file = 'resources/views/hosting/vps.blade.php';
$content = file_get_contents($file);

// We need to find the Dedicated Resources card and change its layout slightly to reduce spacing.
$search1 = '<div class="lg:col-span-1 lg:row-span-2 border border-gray-200 rounded-3xl p-8 flex flex-col hover:border-primary/30 transition-colors group"> <div class="flex-grow flex items-center justify-center w-full mb-6"><img src="{{ asset(\'images/Dedicated Resources.webp\') }}" alt="Dedicated Resources" class="max-w-full h-auto rounded-xl drop-shadow-lg group-hover:-translate-y-2 transition-transform duration-500"></div> <div class="text-center mt-auto">';
$replace1 = '<div class="lg:col-span-1 lg:row-span-2 border border-gray-200 rounded-3xl p-8 flex flex-col justify-center hover:border-primary/30 transition-colors group"> <div class="flex items-center justify-center w-full mb-8"><img src="{{ asset(\'images/Dedicated Resources.webp\') }}" alt="Dedicated Resources" class="max-w-[85%] h-auto rounded-xl drop-shadow-lg group-hover:-translate-y-2 transition-transform duration-500"></div> <div class="text-center">';

$content = str_replace($search1, $replace1, $content, $count1);

file_put_contents($file, $content);
echo "Replaced 1: $count1\n";
