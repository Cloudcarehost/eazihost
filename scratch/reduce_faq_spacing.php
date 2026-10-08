<?php
$file = 'resources/views/user/home.blade.php';
$content = file_get_contents($file);

// 1. Reduce section top padding
$content = str_replace('<section class="py-6 md:py-16 bg-white ">', '<section class="pt-4 pb-10 md:pt-6 md:pb-16 bg-white ">', $content);

// 2. Reduce gap between the title and the FAQ boxes
$content = str_replace('<div class="text-center mb-8 md:mb-10 space-y-4">', '<div class="text-center mb-6 space-y-3">', $content);

// 3. Reduce gap between the FAQ boxes
$content = str_replace('<div class="space-y-4">', '<div class="space-y-2.5">', $content);

// 4. Reduce padding inside each FAQ button
$content = str_replace('<button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">', '<button class="faq-toggle w-full px-5 py-4 flex justify-between items-center text-left focus:outline-none">', $content);

// 5. Reduce padding inside each FAQ content
$content = str_replace('<div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">', '<div class="faq-content hidden px-5 pb-5 text-neutral-500 leading-relaxed font-medium">', $content);

file_put_contents($file, $content);
echo "FAQ spacing successfully compressed!\n";
