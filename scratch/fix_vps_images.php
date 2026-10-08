<?php
$file = __DIR__ . '/../resources/views/hosting/vps.blade.php';
$content = file_get_contents($file);

// Replace 1: Benefits of VPS vector illustration
$target1 = '<x-vector-illustration name="cloud-hosting" alt="VPS Server Benefits" class="relative z-10 w-full max-w-md opacity-90 filter drop-shadow-xl faded-img hover-lift" />';
$replacement1 = '<img src="{{ asset(\'images/benefits-of-vps.webp\') }}" alt="Benefits of VPS Hosting: Better Performance, Dedicated Resources, Scalability, and Root Access" width="800" height="600" class="relative z-10 w-full h-auto max-w-md drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)] hover:-translate-y-2 transition-transform duration-500" loading="lazy" decoding="async">';
$content = str_replace($target1, $replacement1, $content);

// Replace 2: Why Choose cloudcarehost VPS Mockup
// We will replace the <!-- Right UI Mockup -->... until the end of its relative w-full container.
$pattern2 = '/<!-- Right UI Mockup -->\s*<div class="relative w-full h-\[500px\] flex items-center justify-center">\s*<div class="absolute inset-0 bg-primary\/10 blur-\[100px\] rounded-full pointer-events-none"><\/div>\s*<!-- Floating Dashboard UI -->.*?<\/div>\s*<\/div>\s*<\/div>\s*<\/div>/s';
// Wait, regex might fail if I miscount the divs.
// Let's use preg_replace on <!-- Floating Dashboard UI --> ... to before <script> is dangerous.
// Let's just find the exact string of the mockup by grabbing it from '<!-- Right UI Mockup -->' to the last '</div>' before '<script>'.
$start_marker = '<!-- Right UI Mockup -->';
$end_marker = '<script>';
$pos1 = strpos($content, $start_marker);
$pos2 = strpos($content, $end_marker, $pos1);

if ($pos1 !== false && $pos2 !== false) {
    $before = substr($content, 0, $pos1);
    $mockup_and_closings = substr($content, $pos1, $pos2 - $pos1);
    $after = substr($content, $pos2);
    
    // The $mockup_and_closings string contains the mockup and some closing divs.
    // e.g. "<!-- Right UI Mockup --> <div ... > ... </div> </div> </div> </div> "
    // We want to replace the mockup part, which is the first child of the Right UI Mockup section.
    // Let's just replace the <!-- Floating Dashboard UI -->... group.
    
    // The easiest way is to replace the entire <div class="relative w-full h-[500px]..."> ... </div> 
    // But how many closing divs belong to the grid? 
    // In the Blade file, the structure is:
    // <div class="grid grid-cols-1 lg:grid-cols-2 ...">
    //   <div class="space-y-4 ..."> (Accordion Left) </div>
    //   <!-- Right UI Mockup -->
    //   <div class="relative w-full h-[500px] ..."> ... </div>
    // </div>
    // </div>
    // <script>
    
    // So there are TWO closing divs after the mockup's own closing div!
    // Mockup div itself has `</div>`.
    // Then `</div>` for grid.
    // Then `</div>` for container.
    // So we need to provide those closing divs.
    
    $replacement = '<!-- Right UI Mockup -->
    <div class="relative w-full flex items-center justify-center py-8">
        <div class="absolute inset-0 bg-primary/10 blur-[100px] rounded-full pointer-events-none"></div>
        <img src="{{ asset(\'images/why-choose-cloudcarehost-vps.webp\') }}" alt="Why Choose cloudcarehost VPS: High Performance, Reliability and Enterprise Hardware" width="800" height="600" class="relative z-10 w-full h-auto max-w-lg drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)] hover:-translate-y-2 transition-transform duration-500" loading="lazy" decoding="async">
    </div>
</div>
</div>
';

    $content = $before . $replacement . $after;
}

file_put_contents($file, $content);
echo "Replaced successfully!\n";
