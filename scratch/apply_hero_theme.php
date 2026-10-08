<?php
$files = [
    'resources/views/hosting/shared.blade.php',
    'resources/views/hosting/wordpress.blade.php',
    'resources/views/hosting/vps.blade.php',
    'resources/views/hosting/dedicated.blade.php',
    'resources/views/hosting/woocommerce.blade.php',
    'resources/views/hosting/woocommerce_v2.blade.php',
    'resources/views/hosting/reseller.blade.php'
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);
    
    // Find the first <section> tag
    $pos = strpos($content, '<section');
    if ($pos !== false) {
        $endPos = strpos($content, '>', $pos);
        $sectionTag = substr($content, $pos, $endPos - $pos + 1);
        
        // Remove bg-white, bg-gray-50
        $newTag = preg_replace('/\bbg-(white|gray-50|slate-50)\b/', '', $sectionTag);
        
        // Ensure bg-hero-gradient and section-hero are present
        if (strpos($newTag, 'bg-hero-gradient') === false) {
            $newTag = str_replace('class="', 'class="bg-hero-gradient section-hero ', $newTag);
            
            // Clean up multiple spaces
            $newTag = preg_replace('/\s+/', ' ', $newTag);
            
            $content = substr_replace($content, $newTag, $pos, strlen($sectionTag));
            file_put_contents($file, $content);
            echo "Updated $file\n";
        } else {
            echo "Already updated $file\n";
        }
    }
}
