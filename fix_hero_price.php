<?php
$dir = __DIR__ . '/resources/views/hosting/';
$files = glob($dir . '*.blade.php');

foreach ($files as $file) {
    $content = file_get_contents($file);
    $original = $content;

    // 1. Remove the JS block
    $jsInjectionStart = 'const heroPrice = document.querySelector(".hero-price");';
    
    // We injected it right before: // Set up click events for billing period buttons
    // So we can find the block and remove it.
    $pattern = '/const heroPrice = document\.querySelector\("\.hero-price"\);.*?if \(heroDiscountBadge \? heroDiscountPercent\) \{.*?\}/s';
    // Actually, regex is risky. Let's just explode by the start and find the end.
    
    if (strpos($content, $jsInjectionStart) !== false) {
        $parts = explode($jsInjectionStart, $content);
        $before = $parts[0];
        $after = $parts[1];
        
        // Find where the JS block ends
        $endMarker = "}\n    // Set up click events for billing period buttons";
        if (strpos($after, $endMarker) !== false) {
            $afterParts = explode($endMarker, $after);
            $content = $before . "// Set up click events for billing period buttons" . $afterParts[1];
        } else {
            // Try fallback end marker
            $endMarker2 = "} // Set up click events";
            $endMarker3 = "}\n\n    // Set up click events";
            
            // just remove everything up to the comment
            $commentPos = strpos($after, '// Set up click events for billing period buttons');
            if ($commentPos !== false) {
                $content = $before . substr($after, $commentPos);
            }
        }
    }

    // 2. Fix the HTML 'hidden' class on the badge
    $badgeSearch = '<div class="hero-discount-badge hidden inline-flex';
    $badgeReplace = '<div class="hero-discount-badge {{ $maxDiscount > 0 ? \'\' : \'hidden\' }} inline-flex';
    
    $content = str_replace($badgeSearch, $badgeReplace, $content);
    
    if ($content !== $original) {
        file_put_contents($file, $content);
        echo "Fixed " . basename($file) . "\n";
    }
}
?>
