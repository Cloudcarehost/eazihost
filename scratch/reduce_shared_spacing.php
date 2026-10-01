<?php
$file = 'resources/views/hosting/shared.blade.php';
$content = file_get_contents($file);

// Replace "section-spacing " with custom padding classes
// Note: Some might just be "section-spacing" without a trailing space at the end of the class attribute,
// but usually it's followed by "bg-white".
$content = str_replace('section-spacing', 'pt-6 pb-10 md:pt-8 md:pb-16', $content);

file_put_contents($file, $content);
echo "Successfully replaced section-spacing in shared.blade.php\n";
