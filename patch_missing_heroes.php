<?php
$files = [
    "resources/views/user/home.blade.php",
    "resources/views/hosting/shared.blade.php",
    "resources/views/hosting/reseller.blade.php",
    "resources/views/hosting/nodejs.blade.php"
];

$logic = <<<PHP
@php 
\$startingPrice = null; 
\$maxDiscount = 0; 
\$currencyPrefix = '$'; 
foreach(\$data as \$plan) { 
    \$price = null; 
    \$discount = 0; 
    if (isset(\$plan->usd_triennially) && \$plan->usd_triennially > 0) { 
        \$price = \$plan->usd_triennially / 36; 
        \$discount = \$plan->usd_discounted_triennially ?? 0; 
    } elseif (isset(\$plan->usd_biennially) && \$plan->usd_biennially > 0) { 
        \$price = \$plan->usd_biennially / 24; 
        \$discount = \$plan->usd_discounted_biennially ?? 0; 
    } elseif (isset(\$plan->usd_annually) && \$plan->usd_annually > 0) { 
        \$price = \$plan->usd_annually / 12; 
        \$discount = \$plan->usd_discounted_annually ?? 0; 
    } elseif (isset(\$plan->usd_semiannually) && \$plan->usd_semiannually > 0) { 
        \$price = \$plan->usd_semiannually / 6; 
        \$discount = \$plan->usd_discounted_semiannually ?? 0; 
    } elseif (isset(\$plan->usd_quarterly) && \$plan->usd_quarterly > 0) { 
        \$price = \$plan->usd_quarterly / 3; 
        \$discount = \$plan->usd_discounted_quaterly ?? 0; 
    } elseif (isset(\$plan->usd_monthly) && \$plan->usd_monthly > 0) { 
        \$price = \$plan->usd_monthly; 
        \$discount = 0; 
    } 
    if (\$price !== null && (\$startingPrice === null || \$price < \$startingPrice)) { 
        \$startingPrice = \$price; 
        \$maxDiscount = \$discount; 
        \$currencyPrefix = \$plan->usd_prefix; 
    } 
} 
@endphp

PHP;

$htmlBlock = <<<HTML
@if(\$startingPrice !== null)
<div class="mb-8">
    <span class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span>
    <div class="text-4xl font-extrabold text-gray-900 font-poppins">
        <div class="flex items-center justify-center lg:justify-start gap-3">
            <div class="hero-price-container">
                <span class="hero-currency">{!! \$currencyPrefix !!}</span><span class="hero-price">{{ number_format(\$startingPrice, 2) }}</span><span class="text-lg text-gray-500 font-normal">/mo</span>
            </div>
            <div class="hero-discount-badge {{ \$maxDiscount > 0 ? '' : 'hidden' }} inline-flex items-center text-sm font-bold text-red-600 bg-red-50 px-2 py-1 rounded">
                Save <span class="hero-discount-percent ml-1">{{ \$maxDiscount > 0 ? round(\$maxDiscount) : 0 }}</span>%
            </div>
        </div>
    </div>
</div>
@endif

HTML;

foreach ($files as $f) {
    if (!file_exists($f)) {
        echo "File $f does not exist\n";
        continue;
    }
    $c = file_get_contents($f);
    if (strpos($c, "Starting From") !== false) {
        echo "Skipping $f, already has Starting From\n";
        continue;
    }

    if ($f === "resources/views/user/home.blade.php") {
        $search = '<div class="flex justify-center lg:justify-start">';
        $replace = $htmlBlock . "\n" . $search;
        $c = str_replace($search, $replace, $c);
    } elseif ($f === "resources/views/hosting/shared.blade.php") {
        $search = '<div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-5">';
        $replace = $htmlBlock . "\n" . $search;
        $c = str_replace($search, $replace, $c);
    } elseif ($f === "resources/views/hosting/reseller.blade.php") {
        $search = '<div class="flex flex-wrap justify-center lg:justify-start gap-4">';
        $replace = $htmlBlock . "\n" . $search;
        $c = str_replace($search, $replace, $c);
    } elseif ($f === "resources/views/hosting/nodejs.blade.php") {
        $search = '<div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">';
        if (strpos($c, $search) !== false) {
            $replace = $htmlBlock . "\n" . $search;
            $c = str_replace($search, $replace, $c);
        } else {
            // fallback
            $search = '<a href="#plansData" class="inline-block bg-primary hover:bg-primary';
            $replace = $htmlBlock . "\n" . $search;
            $c = str_replace($search, $replace, $c);
        }
    }
    
    // Add logic at the very top of the file
    $c = $logic . "\n" . $c;
    file_put_contents($f, $c);
    echo "Updated $f\n";
}
