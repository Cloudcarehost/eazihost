<?php
$file = 'resources/views/hosting/vps.blade.php';
$content = file_get_contents($file);

// Find the start of the grid
$start_marker = '<div class="grid grid-cols-1 md:grid-cols-2 gap-8">';
$end_marker = '</div> </div> </section> <!-- 6. Why Choose cloudcarehost';

$start_pos = strpos($content, $start_marker);
$end_pos = strpos($content, $end_marker);

if ($start_pos !== false && $end_pos !== false) {
    // The exact HTML we want to replace the whole grid with
    // Lowered image max-w percentages.
    $new_grid = '<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Card 1: Dedicated Resources (Top, Full Width) -->
    <div class="md:col-span-2 border border-gray-200 rounded-3xl p-8 flex flex-col md:flex-row items-center gap-8 hover:border-primary/30 transition-colors group">
        <div class="w-full md:w-1/2 flex items-center justify-center">
            <img src="{{ asset(\'images/Dedicated Resources.webp\') }}" alt="Dedicated Resources" class="max-w-[55%] h-auto rounded-xl drop-shadow-lg group-hover:-translate-y-2 transition-transform duration-500">
        </div>
        <div class="w-full md:w-1/2 text-center md:text-left">
            <h3 class="text-2xl font-bold mb-3 text-gray-900">Dedicated Resources</h3>
            <p class="text-gray-600 text-base leading-relaxed">Receive guaranteed CPU, RAM, and storage for reliable performance, even during periods of high traffic.</p>
        </div>
    </div>

    <!-- Card 2: Full Root Access (Middle Left) -->
    <div class="border border-gray-200 rounded-3xl p-8 flex flex-col hover:border-primary/30 transition-colors group overflow-hidden">
        <div class="flex-grow flex justify-center items-center w-full mb-6 relative h-48">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] to-transparent"></div>
            <div class="bg-white border border-gray-200 w-full max-w-[280px] rounded-xl shadow-2xl overflow-hidden text-left relative z-10 group-hover:scale-105 transition-transform duration-500">
                <div class="/80 px-4 py-2.5 flex items-center gap-2 /50">
                    <i class="fas fa-terminal text-gray-600 text-xs"></i>
                    <span class="text-[10px] text-gray-600 font-medium">root@server:~</span>
                </div>
                <div class="p-4 text-xs font-mono text-primary leading-relaxed">
                    <div class="text-gray-500 mb-2">Login successful.</div>
                    <div class="flex gap-2"><span class="text-primary">root@server:~#</span> <span class="text-gray-900">sudo apt update</span></div>
                    <div class="text-gray-600 mt-1"><i class="fas fa-check text-primary mr-1"></i> Packages updated</div>
                    <div class="flex gap-2 mt-2"><span class="text-primary">root@server:~#</span> <span class="text-gray-900">systemctl restart</span></div>
                    <div class="flex items-center gap-1 mt-1"><div class="w-2 h-4 bg-primary animate-pulse"></div></div>
                </div>
            </div>
        </div>
        <div class="text-center mt-auto">
            <h3 class="text-xl font-bold mb-3 text-gray-900">Full Root Access</h3>
            <p class="text-gray-600 text-sm leading-relaxed">Install custom software, configure server settings, and manage your VPS with complete administrative control.</p>
        </div>
    </div>

    <!-- Card 3: Secure Server Isolation (Middle Right) -->
    <div class="border border-gray-200 rounded-3xl p-8 flex flex-col hover:border-primary/30 transition-colors group">
        <div class="flex-grow flex items-center justify-center w-full mb-6">
            <img src="{{ asset(\'images/Secure Server Isolation.webp\') }}" alt="Secure Server Isolation" class="max-w-[45%] h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500">
        </div>
        <div class="text-center mt-auto">
            <h3 class="text-xl font-bold mb-3 text-gray-900">Secure Server Isolation</h3>
            <p class="text-gray-600 text-sm leading-relaxed">Every virtual machine runs independently through a hypervisor, helping improve security and workload isolation.</p>
        </div>
    </div>

    <!-- Card 4: Flexible OS (Bottom, Full Width) -->
    <div class="md:col-span-2 border border-gray-200 rounded-3xl p-8 flex flex-col md:flex-row items-center gap-8 hover:border-primary/30 transition-colors group">
        <div class="w-full md:w-1/2 text-center md:text-left order-2 md:order-1">
            <h3 class="text-2xl font-bold mb-3 text-gray-900">Flexible OS</h3>
            <p class="text-gray-600 text-base leading-relaxed">Choose from popular Linux VPS distributions or Windows VPS to match your application requirements.</p>
        </div>
        <div class="w-full md:w-1/2 flex items-center justify-center order-1 md:order-2">
            <img src="{{ asset(\'images/flexible OS.webp\') }}" alt="Flexible OS" class="max-w-[55%] h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500">
        </div>
    </div>
</div>';

    // Minify it to one line so it matches the rest of the file format safely
    $new_grid_minified = preg_replace('/\s+/', ' ', $new_grid);

    // Extract everything before and after the grid
    $before = substr($content, 0, $start_pos);
    $after = substr($content, $end_pos);

    $new_content = $before . $new_grid_minified . " " . $after;

    file_put_contents($file, $new_content);
    echo "Image sizes lowered successfully.\n";
} else {
    echo "Could not find start or end markers.\n";
    if ($start_pos === false) echo "Start missing.\n";
    if ($end_pos === false) echo "End missing.\n";
}
