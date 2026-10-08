<?php
$file = __DIR__ . '/../resources/views/hosting/vps.blade.php';
$content = file_get_contents($file);

// Replace 1: Benefits of VPS vector illustration
$target1 = '<x-vector-illustration name="cloud-hosting" alt="VPS Server Benefits" class="relative z-10 w-full max-w-md opacity-90 filter drop-shadow-xl faded-img hover-lift" />';
$replacement1 = '<img src="{{ asset(\'images/benefits-of-vps.webp\') }}" alt="Benefits of VPS Hosting: Better Performance, Dedicated Resources, Scalability, and Root Access" width="800" height="600" class="relative z-10 w-full h-auto max-w-md drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)] hover:-translate-y-2 transition-transform duration-500" loading="lazy" decoding="async">';
$content = str_replace($target1, $replacement1, $content);

// Replace 2: Why Choose cloudcarehost VPS Mockup
// We will replace <!-- Floating Dashboard UI --> and all its contents with the image.
$pattern2 = '/<!-- Floating Dashboard UI -->.*?<!-- \/Floating Dashboard UI -->/s';
// Wait, is there a closing comment? Probably not.
// Let's use string manipulation safely.
// The mockup starts with: <div class="relative w-full max-w-md bg-white border border-gray-200 border-gray-300 rounded-2xl shadow-2xl overflow-hidden group">
// And we want to replace it. Let's find exactly what to replace using regex.
$pattern2 = '/<!-- Floating Dashboard UI -->.*?<script>/s';
$replacement2 = '<img src="{{ asset(\'images/why-choose-cloudcarehost-vps.webp\') }}" alt="Why Choose cloudcarehost VPS: High Performance, Reliability and Enterprise Hardware" width="800" height="600" class="relative z-10 w-full h-auto max-w-md drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)] hover:-translate-y-2 transition-transform duration-500" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <script>';

$content = preg_replace($pattern2, $replacement2, $content);

file_put_contents($file, $content);
echo "Replaced successfully!\n";
