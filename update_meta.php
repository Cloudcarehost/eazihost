<?php
$pages = [
    "resources/views/user/home.blade.php" => [
        "title" => "CloudCareHost | Reliable Hosting Built for Growth",
        "desc" => "Power your website with reliable, high-performance hosting built for speed, security & growth. Get dependable infrastructure and expert support."
    ],
    "resources/views/hosting/shared.blade.php" => [
        "title" => "Shared Hosting from $1.13/mo | No Hidden Costs",
        "desc" => "Cheap shared hosting without the surprises. Start at $1.13/mo with free SSL, daily backups, fast performance & reliable support for your website."
    ],
    "resources/views/hosting/wordpress.blade.php" => [
        "title" => "Cheap Managed WordPress Hosting | Fast & Secure",
        "desc" => "Looking for cheap managed WordPress hosting? Get hassle-free management, fast speeds, free SSL & reliable support to keep your site running smoothly."
    ],
    "resources/views/hosting/vps.blade.php" => [
        "title" => "Managed VPS Hosting | Cheap, Reliable & Fast",
        "desc" => "Upgrade to cheap, reliable managed VPS hosting with dedicated resources, NVMe storage, strong security & expert support for growing websites."
    ],
    "resources/views/hosting/dedicated.blade.php" => [
        "title" => "Dedicated Server Hosting | Maximum Power & Control",
        "desc" => "Take full control with dedicated server hosting built for demanding workloads. Get powerful resources, enterprise-grade security & reliable performance."
    ],
    "resources/views/hosting/nodejs.blade.php" => [
        "title" => "Node.js Hosting | Deploy Faster, Build Without Limits",
        "desc" => "Built for Node.js developers. Launch apps faster with optimized hosting, easy deployment, scalable resources, free SSL & dependable performance."
    ],
    "resources/views/hosting/woocommerce.blade.php" => [
        "title" => "WooCommerce Hosting | Make Your Store Sell Faster",
        "desc" => "Keep your WooCommerce store fast, secure & ready for customers. Get optimized hosting with reliable performance, SSL, backups & easy management."
    ],
    "resources/views/hosting/reseller.blade.php" => [
        "title" => "Reseller Hosting | Launch Your Own Hosting Business",
        "desc" => "Start your own hosting business with powerful reseller hosting. Sell hosting under your brand, manage clients with ease & grow recurring revenue."
    ],
    "resources/views/user/ai-builder.blade.php" => [
        "title" => "AI Website Builder | Turn Ideas Into Websites Fast",
        "desc" => "Have an idea? Let AI build the website. Create pages, write content & shape your design in minutes, then launch your site with ease."
    ],
    "resources/views/user/domain-name.blade.php" => [
        "title" => "Buy a Domain Name | Find Your Perfect Web Address",
        "desc" => "Find the perfect domain for your brand, business or idea. Search, register & manage your domain with ease and make your mark online."
    ]
];

foreach ($pages as $file => $meta) {
    if (!file_exists($file)) {
        echo "File not found: $file\n";
        continue;
    }
    $content = file_get_contents($file);

    // Replace Title
    // Handles @section('title', 'old title')
    $content = preg_replace("/@section\(\s*(['\"]?)title\\1\s*,\s*(['\"]?)(.*?)\\2\s*\)/s", "@section('title', '" . addslashes($meta['title']) . "')", $content);

    // Replace Meta Description
    // Handles @section('meta_description', 'old desc')
    $content = preg_replace("/@section\(\s*(['\"]?)meta_description\\1\s*,\s*(['\"]?)(.*?)\\2\s*\)/s", "@section('meta_description', '" . addslashes($meta['desc']) . "')", $content);
    
    file_put_contents($file, $content);
    echo "Updated $file\n";
}
