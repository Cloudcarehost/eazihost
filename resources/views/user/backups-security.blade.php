<x-user-layout>
    @section('title', 'Website Backups & Security Solutions - CloudCareHost')
    @section('meta_description', 'Keep your website secure with CloudCareHost backups & advanced security. Automatic daily backups, malware scanning, DDoS protection, and premium firewalls.')
    @section('meta_keywords', 'website backups, website security, automated backups, malware protection, firewalls, ddos protection')
    @section('meta_author', 'Cloud Care Host')

    <!-- Hero Section -->
    <section class="relative min-h-[70vh] flex items-center justify-center py-20 overflow-hidden" style="background: #0b0f19;">
        <!-- Glow Overlay -->
        <div class="absolute inset-0" style="background: radial-gradient(circle at 50% 30%, rgba(99, 102, 241, 0.15) 0%, transparent 60%);"></div>

        <div class="container max-w-screen-xl mx-auto px-4 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Text -->
            <div class="lg:col-span-7 space-y-6 text-left animate__animated animate__fadeInLeft">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-500/10 text-orange-300 border border-orange-500/20">
                    <span class="w-1.5 h-1.5 bg-orange-400 rounded-full animate-ping"></span>
                    24/7 Enterprise Protection
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight font-montserrat">
                    Advanced Security & <br>
                    <span class="bg-gradient-to-r from-orange-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                        Automated Backups
                    </span>
                </h1>
                <p class="text-lg text-gray-300 leading-relaxed max-w-xl">
                    Protect your hard work from hardware failures, cyber attacks, and accidental deletions. Our comprehensive security suite guarantees website continuity with daily backups and live defense.
                </p>

                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="#features-section" class="btn-accent px-6 py-3.5 rounded-xl font-semibold text-white shadow-lg shadow-orange-500/20 hover:shadow-orange-500/30 transition-all transform hover:-translate-y-0.5">
                        Explore Security Features
                    </a>
                    <a href="{{ route('contact') }}" class="px-6 py-3.5 rounded-xl font-semibold text-gray-300 hover:text-white transition-colors border border-gray-700 hover:bg-gray-800/30">
                        Ask For Security Audit
                    </a>
                </div>
            </div>

            <!-- Right 3D/Vector graphic -->
            <div class="lg:col-span-5 flex justify-center animate__animated animate__fadeInRight">
                <div class="relative w-72 h-72 sm:w-96 sm:h-96 flex items-center justify-center">
                    <!-- Glow effect behind illustration -->
                    <div class="absolute inset-0 bg-orange-500/10 rounded-full blur-3xl"></div>
                    <svg class="w-full h-full text-orange-500" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="100" cy="100" r="80" fill="url(#paint0_linear)" fill-opacity="0.05" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4" />
                        <!-- Shield Representation -->
                        <path d="M100 45C115 45 130 50 145 60C145 110 120 145 100 160C80 145 55 110 55 60C70 50 85 45 100 45Z" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                        <path d="M100 70V135M85 85H115M90 115H110" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                        <defs>
                            <linearGradient id="paint0_linear" x1="100" y1="20" x2="100" y2="180" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#6366f1" />
                                <stop offset="1" stop-color="#ec4899" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Detailed Security Features -->
    <section id="features-section" class="section-darker py-20 relative animate__animated animate__fadeIn" style="background: #0a0e17;">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-white mb-4">Enterprise-grade Security Features</h2>
                <p class="text-gray-400 text-lg">Every hosting account includes standard protection systems configured and managed by our sysadmin team.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gray-800/30 border border-gray-700/40 p-8 rounded-2xl hover:border-orange-500/30 transition-all group hover:-translate-y-1 duration-300">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-history text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Daily Automated Backups</h3>
                    <p class="text-gray-400 leading-relaxed">We take daily offsite copies of your website files, databases, and emails, keeping retention historical cycles so you can restore with a single click.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gray-800/30 border border-gray-700/40 p-8 rounded-2xl hover:border-orange-500/30 transition-all group hover:-translate-y-1 duration-300">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-bug text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Malware Scanning</h3>
                    <p class="text-gray-400 leading-relaxed">Our automated scanners inspect files in real-time to detect, isolate, and remove malware injections, backdoors, and trojans before they harm your website.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gray-800/30 border border-gray-700/40 p-8 rounded-2xl hover:border-orange-500/30 transition-all group hover:-translate-y-1 duration-300">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-shield-virus text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Web Application Firewall</h3>
                    <p class="text-gray-400 leading-relaxed">Our advanced WAF inspects HTTP/HTTPS traffic to prevent SQL injection, cross-site scripting (XSS), brute force login attacks, and zero-day vulnerabilities.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gray-800/30 border border-gray-700/40 p-8 rounded-2xl hover:border-orange-500/30 transition-all group hover:-translate-y-1 duration-300">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-network-wired text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">DDoS Protection</h3>
                    <p class="text-gray-400 leading-relaxed">Our infrastructure has built-in network filters designed to absorb and filter out massive high-volume DDoS floods, keeping your application fast and online.</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-gray-800/30 border border-gray-700/40 p-8 rounded-2xl hover:border-orange-500/30 transition-all group hover:-translate-y-1 duration-300">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-lock text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Free SSL Encryption</h3>
                    <p class="text-gray-400 leading-relaxed">Secure data transit for all your domain names and subdomains with automatic, auto-renewing Let's Encrypt certificates deployed with every domain host.</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-gray-800/30 border border-gray-700/40 p-8 rounded-2xl hover:border-orange-500/30 transition-all group hover:-translate-y-1 duration-300">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-check text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Two-Factor Auth (2FA)</h3>
                    <p class="text-gray-400 leading-relaxed">Protect your hosting control panels (cPanel/DirectAdmin/Client Area) with mandatory/optional 2FA using Google Authenticator or hardware keys.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Live Status Section -->
    <section class="py-20" style="background: #0b0f19;">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-sm font-semibold mb-6">
                <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                All Systems Operational
            </div>
            <h2 class="text-3xl md:text-5xl font-extrabold font-montserrat text-white mb-6">Rest Easy with Proactive Protection</h2>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-10">We check database health, storage node status, backup snapshots, and firewall rules in real-time, delivering a reliable 99.99% uptime guarantee.</p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
                <div class="p-6 bg-gray-800/20 border border-gray-700/30 rounded-2xl">
                    <div class="text-3xl font-extrabold text-white mb-1">99.99%</div>
                    <div class="text-xs text-gray-500">Security Uptime</div>
                </div>
                <div class="p-6 bg-gray-800/20 border border-gray-700/30 rounded-2xl">
                    <div class="text-3xl font-extrabold text-white mb-1">24/7/365</div>
                    <div class="text-xs text-gray-500">Active Monitoring</div>
                </div>
                <div class="p-6 bg-gray-800/20 border border-gray-700/30 rounded-2xl">
                    <div class="text-3xl font-extrabold text-white mb-1">1 Click</div>
                    <div class="text-xs text-gray-500">Backup Restoration</div>
                </div>
                <div class="p-6 bg-gray-800/20 border border-gray-700/30 rounded-2xl">
                    <div class="text-3xl font-extrabold text-white mb-1">Zero</div>
                    <div class="text-xs text-gray-500">Threat Leaks</div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section-darker py-20" style="background: #0a0e17;">
        <div class="container max-w-screen-md mx-auto px-4">
            <h2 class="text-3xl font-bold font-montserrat text-white mb-10 text-center">Frequently Asked Questions</h2>

            <div class="space-y-4">
                <details class="border-b border-gray-800 pb-4 group">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>Where are my backups stored?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400 group-open:rotate-180"></i>
                    </summary>
                    <div class="mt-2 text-gray-400 text-sm">
                        <p>Backups are stored offsite on isolated, secure storage nodes in separate geographic locations. This ensures absolute protection even in extreme hardware failure cases.</p>
                    </div>
                </details>

                <details class="border-b border-gray-800 pb-4 group">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>How can I restore my website from a backup?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400 group-open:rotate-180"></i>
                    </summary>
                    <div class="mt-2 text-gray-400 text-sm">
                        <p>You can restore database or file backups directly from your CloudCareHost cPanel/DirectAdmin control panel under the JetBackup/Backups section in 1 click. Alternatively, contact support and we will restore it for you.</p>
                    </div>
                </details>

                <details class="border-b border-gray-800 pb-4 group">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>Do you help if my site is hacked or infected?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400 group-open:rotate-180"></i>
                    </summary>
                    <div class="mt-2 text-gray-400 text-sm">
                        <p>Yes. If your site is compromised, our security experts will quarantine threat vectors, scrub files to remove injection scripts, and restore clean configurations immediately, completely free of charge.</p>
                    </div>
                </details>
            </div>
        </div>
    </section>

    <style>
        details > summary::-webkit-details-marker {
            display: none;
        }
    </style>
</x-user-layout>
