<x-user-layout>
    @section('title', 'Free Website Migration Service | Hassle-Free Transfer - CloudCareHost')
    @section('meta_description', 'Migrate your website to CloudCareHost for free with zero downtime. Our experts handle the files, databases, and emails migration while you sit back.')
    @section('meta_keywords', 'free website migration, migrate website, website transfer, web hosting migration, move website to new host, zero downtime migration')
    @section('meta_author', 'Cloud Care Host')

    <!-- Hero Section -->
    <section class="relative min-h-[70vh] flex items-center justify-center py-20 overflow-hidden" style="background: #0b0f19;">
        <!-- Glow Overlay -->
        <div class="absolute inset-0" style="background: radial-gradient(circle at 50% 30%, rgba(99, 102, 241, 0.15) 0%, transparent 60%);"></div>

        <div class="container max-w-screen-xl mx-auto px-4 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Text -->
            <div class="lg:col-span-7 space-y-6 text-left animate__animated animate__fadeInLeft">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">
                    <span class="w-1.5 h-1.5 bg-indigo-400 rounded-full animate-ping"></span>
                    100% Free Migration Service
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight font-montserrat">
                    Hassle-Free Website <br>
                    <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                        Migration & Transfer
                    </span>
                </h1>
                <p class="text-lg text-gray-300 leading-relaxed max-w-xl">
                    Moving to a better host shouldn't be stressful. Our dedicated migration team will transfer your website files, databases, and emails from any host to CloudCareHost—completely free and with zero downtime.
                </p>

                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="#migration-form-section" class="btn-accent px-6 py-3.5 rounded-xl font-semibold text-white shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 transition-all transform hover:-translate-y-0.5">
                        Request Free Migration
                    </a>
                    <a href="{{ route('contact') }}" class="px-6 py-3.5 rounded-xl font-semibold text-gray-300 hover:text-white transition-colors border border-gray-700 hover:bg-gray-800/30">
                        Talk to Experts
                    </a>
                </div>
            </div>

            <!-- Right 3D/Vector graphic -->
            <div class="lg:col-span-5 flex justify-center animate__animated animate__fadeInRight">
                <div class="relative w-72 h-72 sm:w-96 sm:h-96 flex items-center justify-center">
                    <!-- Glow effect behind illustration -->
                    <div class="absolute inset-0 bg-indigo-500/10 rounded-full blur-3xl"></div>
                    <svg class="w-full h-full text-indigo-500" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="100" cy="100" r="80" fill="url(#paint0_linear)" fill-opacity="0.05" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4" />
                        <path d="M100 25C58.5786 25 25 58.5786 25 100C25 141.421 58.5786 175 100 175C141.421 175 175 141.421 175 100" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        <circle cx="100" cy="100" r="45" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="2" />
                        <path d="M100 80V120M80 100H120" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                        <path d="M145 75L170 100L145 125" stroke="#f43f5e" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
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

    <!-- Why Us Section -->
    <section class="section-darker py-20 relative" style="background: #0a0e17;">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-white mb-4">Why Migrate to CloudCareHost?</h2>
                <p class="text-gray-400 text-lg">We handle the technical heavy lifting so you can focus on growing your business without any interruption.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gray-800/30 border border-gray-700/40 p-8 rounded-2xl hover:border-indigo-500/30 transition-all group hover:-translate-y-1 duration-300">
                    <div class="w-12 h-12 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-hourglass-half text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Zero Downtime</h3>
                    <p class="text-gray-400 leading-relaxed">Your site remains online and accessible to visitors during the entire migration process. No sales or traffic lost.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gray-800/30 border border-gray-700/40 p-8 rounded-2xl hover:border-indigo-500/30 transition-all group hover:-translate-y-1 duration-300">
                    <div class="w-12 h-12 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-shield text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Safe & Secure</h3>
                    <p class="text-gray-400 leading-relaxed">We carefully back up all files and data before proceeding, ensuring zero data loss and maximum security.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gray-800/30 border border-gray-700/40 p-8 rounded-2xl hover:border-indigo-500/30 transition-all group hover:-translate-y-1 duration-300">
                    <div class="w-12 h-12 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-envelope-open-text text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Email Transfers</h3>
                    <p class="text-gray-400 leading-relaxed">We don't just migrate files; we safely move your professional emails and inboxes without losing important messages.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="py-20" style="background: #0b0f19;">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-white mb-4">How the Migration Process Works</h2>
                <p class="text-gray-400 text-lg">Four simple steps to get your website migrated and configured on CloudCareHost.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                <!-- Step 1 -->
                <div class="relative">
                    <div class="text-5xl font-extrabold text-indigo-500/20 mb-4 font-montserrat">01</div>
                    <h3 class="text-xl font-bold text-white mb-2">Request Transfer</h3>
                    <p class="text-gray-400 text-sm">Fill in the simple request form below with details of your current hosting environment.</p>
                </div>

                <!-- Step 2 -->
                <div class="relative">
                    <div class="text-5xl font-extrabold text-indigo-500/20 mb-4 font-montserrat">02</div>
                    <h3 class="text-xl font-bold text-white mb-2">Expert Review</h3>
                    <p class="text-gray-400 text-sm">Our dedicated support technicians assess your website size, database, and system configurations.</p>
                </div>

                <!-- Step 3 -->
                <div class="relative">
                    <div class="text-5xl font-extrabold text-indigo-500/20 mb-4 font-montserrat">03</div>
                    <h3 class="text-xl font-bold text-white mb-2">Seamless Migration</h3>
                    <p class="text-gray-400 text-sm">We migrate files, databases, and emails securely. We then test the site functionality completely.</p>
                </div>

                <!-- Step 4 -->
                <div class="relative">
                    <div class="text-5xl font-extrabold text-indigo-500/20 mb-4 font-montserrat">04</div>
                    <h3 class="text-xl font-bold text-white mb-2">Go Live!</h3>
                    <p class="text-gray-400 text-sm">Once verified, we guide you to change your DNS records to point to your new CloudCareHost server.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Migration Form Section -->
    <section id="migration-form-section" class="section-darker py-20" style="background: #0a0e17;">
        <div class="container max-w-screen-md mx-auto px-4">
            <div class="bg-gray-800/20 border border-gray-700/50 rounded-3xl p-8 sm:p-12 shadow-2xl relative">
                <div class="absolute inset-0 bg-gradient-to-tr from-indigo-500/5 to-purple-500/5 rounded-3xl pointer-events-none"></div>

                <div class="relative z-10">
                    <h3 class="text-2xl sm:text-3xl font-extrabold font-montserrat text-white mb-2 text-center">Submit Migration Request</h3>
                    <p class="text-gray-400 text-center text-sm mb-8">Ready to switch? Share your details and our team will get back to you within 30 minutes.</p>

                    <form class="space-y-6" onsubmit="event.preventDefault(); alert('Thank you! Your migration request has been submitted. A team member will contact you shortly.');">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">Your Name</label>
                                <input type="text" required class="w-full bg-gray-900/60 border border-gray-700/60 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-500/80 text-sm transition-colors" placeholder="John Doe">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">Email Address</label>
                                <input type="email" required class="w-full bg-gray-900/60 border border-gray-700/60 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-500/80 text-sm transition-colors" placeholder="john@example.com">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Your Domain Name</label>
                            <input type="text" required class="w-full bg-gray-900/60 border border-gray-700/60 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-500/80 text-sm transition-colors" placeholder="mywebsite.com">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Current Hosting Provider</label>
                            <input type="text" required class="w-full bg-gray-900/60 border border-gray-700/60 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-500/80 text-sm transition-colors" placeholder="GoDaddy, Hostinger, Bluehost...">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Additional details / Notes</label>
                            <textarea rows="4" class="w-full bg-gray-900/60 border border-gray-700/60 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-500/80 text-sm transition-colors" placeholder="Specify CMS (e.g. WordPress, Joomla), size, or special requirements..."></textarea>
                        </div>

                        <button type="submit" class="w-full btn-accent py-4 rounded-xl font-bold text-white shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 transition-all">
                            Submit Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20" style="background: #0b0f19;">
        <div class="container max-w-screen-md mx-auto px-4">
            <h2 class="text-3xl font-bold font-montserrat text-white mb-10 text-center">Frequently Asked Questions</h2>

            <div class="space-y-4">
                <details class="border-b border-gray-800 pb-4 group">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>How much does migration cost?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400 group-open:rotate-180"></i>
                    </summary>
                    <div class="mt-2 text-gray-400 text-sm">
                        <p>It is 100% free! We do not charge anything for migration regardless of site size, database size, or number of email accounts.</p>
                    </div>
                </details>

                <details class="border-b border-gray-800 pb-4 group">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>Will my website experience any downtime?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400 group-open:rotate-180"></i>
                    </summary>
                    <div class="mt-2 text-gray-400 text-sm">
                        <p>No, we copy and mirror your files onto CloudCareHost servers first. Once we confirm everything works perfectly, we point your DNS records over, ensuring zero downtime.</p>
                    </div>
                </details>

                <details class="border-b border-gray-800 pb-4 group">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>How long does the migration take?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400 group-open:rotate-180"></i>
                    </summary>
                    <div class="mt-2 text-gray-400 text-sm">
                        <p>Most migrations are completed within 2 to 6 hours, depending on the amount of content, database sizes, and email sizes.</p>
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
