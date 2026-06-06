<header class="sticky top-0 z-50 border-b" style="background: rgba(11, 15, 25, 0.95); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-color: rgba(55, 65, 81, 0.4);">
    <div class="container max-w-screen-xl mx-auto px-4">
        <nav class="flex justify-between items-center py-4">
            <!-- Logo -->
            <a href="{{ route('user.home') }}" class="flex items-center flex-shrink-0">
                <!-- Logo Icon -->
                <div
                    class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-tr from-indigo-600 via-purple-500 to-pink-500 rounded-xl sm:rounded-2xl flex items-center justify-center mr-2 sm:mr-3 shadow-lg shadow-indigo-500/20">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" viewBox="0 0 24 24" class="sm:w-7 sm:h-7">
                        <!-- Cloud Shape -->
                        <path d="M7 18a5 5 0 010-10 6.5 6.5 0 0112.5 1.5A4.5 4.5 0 0119 18H7z" />
                        <!-- Hosting / Network Lines -->
                        <path d="M9 20h6M12 16v8" stroke="white" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>

                <!-- Logo Text -->
                <div>
                    <div
                        class="text-xl sm:text-2xl leading-none font-extrabold font-montserrat bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                        CloudCare
                    </div>
                    <div class="text-[10px] sm:text-sm tracking-widest text-gray-500 font-medium font-montserrat uppercase">
                        Host
                    </div>
                </div>
            </a>

            <!-- Desktop Navigation with Dropdowns -->
            <ul class="hidden lg:flex gap-5 xl:gap-6 items-center">

                <!-- Domains -->
                <li class="relative group">
                    <a href="{{route('domain-name')}}"
                        class="flex items-center text-gray-300 hover:text-indigo-400 font-medium transition-colors text-sm relative after:absolute after:bottom-[-5px] after:left-0 after:w-0 after:h-0.5 after:bg-indigo-500 after:transition-all group-hover:after:w-full">
                        Domain
                    </a>
                </li>

                <!-- Hosting Dropdown -->
                <li class="relative group">
                    <button
                        class="flex items-center text-gray-300 hover:text-indigo-400 font-medium transition-colors text-sm relative after:absolute after:bottom-[-5px] after:left-0 after:w-0 after:h-0.5 after:bg-indigo-500 after:transition-all group-hover:after:w-full">
                        Cloud Hosting <i
                            class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180"></i>
                    </button>
                    <div
                        class="absolute left-0 mt-2 w-72 rounded-xl shadow-2xl z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2"
                        style="background: #1e293b; border: 1px solid rgba(55, 65, 81, 0.6);">
                        <div class="py-2">
                            <!-- Shared Hosting -->
                            <a href="{{ route('hosting.shared') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fas fa-server text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">Shared Hosting</div>
                                    <div class="text-xs text-gray-500 mt-1">Perfect for small websites and blogs</div>
                                </div>
                            </a>

                            <!-- WordPress Hosting -->
                            <a href="{{ route('hosting.wordpress') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fab fa-wordpress text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">WordPress Hosting</div>
                                    <div class="text-xs text-gray-500 mt-1">Optimized for WordPress performance</div>
                                </div>
                            </a>

                            <!-- VPS Hosting -->
                            <a href="{{ route('hosting.vps') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fas fa-cloud text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">VPS Hosting</div>
                                    <div class="text-xs text-gray-500 mt-1">Dedicated resources for growing sites</div>
                                </div>
                            </a>

                            <!-- Dedicated Hosting -->
                            <a href="{{ route('hosting.dedicated') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fas fa-tachometer-alt text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">Dedicated Hosting</div>
                                    <div class="text-xs text-gray-500 mt-1">Full server control for high traffic</div>
                                </div>
                            </a>

                            <!-- NodeJS Hosting -->
                            <a href="{{ route('hosting.nodejs') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fab fa-node-js text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">Node.js Hosting</div>
                                    <div class="text-xs text-gray-500 mt-1">Blazing fast & developer-friendly</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </li>

                <!-- Business Solution Dropdown -->
                <li class="relative group">
                    <button
                        class="flex items-center text-gray-300 hover:text-indigo-400 font-medium transition-colors text-sm relative after:absolute after:bottom-[-5px] after:left-0 after:w-0 after:h-0.5 after:bg-indigo-500 after:transition-all group-hover:after:w-full">
                        Business Solution <i
                            class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180"></i>
                    </button>
                    <div
                        class="absolute left-0 mt-2 w-72 rounded-xl shadow-2xl z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2"
                        style="background: #1e293b; border: 1px solid rgba(55, 65, 81, 0.6);">
                        <div class="py-2">
                            <!-- WooCommerce Hosting -->
                            <a href="{{ route('hosting.woocommerce') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fab fa-wordpress-simple text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">WooCommerce Hosting</div>
                                    <div class="text-xs text-gray-500 mt-1">Optimized for online stores</div>
                                </div>
                            </a>

                            <!-- Reseller Hosting -->
                            <a href="{{ route('hosting.reseller') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fas fa-users text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">Reseller Hosting</div>
                                    <div class="text-xs text-gray-500 mt-1">Start your own hosting business</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </li>

                <li class="relative group">
                    <a href="{{route('development')}}"
                        class="flex items-center text-gray-300 hover:text-indigo-400 font-medium transition-colors text-sm relative after:absolute after:bottom-[-5px] after:left-0 after:w-0 after:h-0.5 after:bg-indigo-500 after:transition-all group-hover:after:w-full">
                        Development
                    </a>
                </li>

                <!-- Help & Resources Dropdown -->
                <li class="relative group">
                    <button
                        class="flex items-center text-gray-300 hover:text-indigo-400 font-medium transition-colors text-sm relative after:absolute after:bottom-[-5px] after:left-0 after:w-0 after:h-0.5 after:bg-indigo-500 after:transition-all group-hover:after:w-full">
                        Support <i
                            class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180"></i>
                    </button>
                    <div
                        class="absolute left-0 mt-2 w-72 rounded-xl shadow-2xl z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2"
                        style="background: #1e293b; border: 1px solid rgba(55, 65, 81, 0.6);">
                        <div class="py-2">
                            <!-- Knowledgebase -->
                            <a href="{{ route('knowledge-base') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fas fa-book text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">Knowledgebase</div>
                                    <div class="text-xs text-gray-500 mt-1">Guides, tutorials and FAQs</div>
                                </div>
                            </a>

                            <!-- Contact Us -->
                            <a href="{{ route('contact') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fas fa-headset text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">Contact Us</div>
                                    <div class="text-xs text-gray-500 mt-1">24/7 expert support</div>
                                </div>
                            </a>

                            <!-- Blog -->
                            <a href="{{ route('articles') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fas fa-newspaper text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">Blog</div>
                                    <div class="text-xs text-gray-500 mt-1">Latest news and tips</div>
                                </div>
                            </a>

                            <!-- About Us -->
                            <a href="{{ route('about-us') }}"
                                class="flex items-start px-4 py-3 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors group/item">
                                <div class="mr-3 mt-0.5 text-indigo-400">
                                    <i class="fas fa-info-circle text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-medium group-hover/item:text-indigo-400">About Us</div>
                                    <div class="text-xs text-gray-500 mt-1">Learn about CloudCareHost</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>

            <!-- Auth Links (Desktop) -->
            <div class="hidden lg:flex items-center gap-3">
                <!-- Currency Selector -->
                <div class="relative group">
                    <button class="flex items-center text-gray-300 hover:text-indigo-400 font-medium text-sm px-3 py-2 rounded-lg transition-colors" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);">
                        <span id="current-currency-symbol">{{ session('currency') == 'INR' ? '₹' : (session('currency') == 'EUR' ? '€' : (session('currency') == 'AED' ? 'د.إ.' : (session('currency') == 'AUD' ? 'A$' : '$'))) }}</span>
                        <span class="ml-1" id="current-currency-code">{{ session('currency', 'USD') }}</span>
                        <i class="fas fa-chevron-down ml-1.5 text-[10px]"></i>
                    </button>
                    <div
                        class="absolute right-0 mt-2 w-40 rounded-xl shadow-2xl z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2"
                        style="background: #1e293b; border: 1px solid rgba(55, 65, 81, 0.6);">
                        <div class="py-2 max-h-60 overflow-y-auto" id="currency-dropdown">
                            <div class="px-4 py-2 text-gray-500 text-sm">Loading...</div>
                        </div>
                    </div>
                </div>
                <a href="https://clients.cloudcarehost.com/login"
                    class="btn-accent text-sm px-4 py-2 rounded-lg font-medium">CLIENT
                    AREA</a>
            </div>

            <!-- Mobile Menu Button -->
            <button class="lg:hidden flex flex-col gap-1.5 p-2" id="mobileMenuButton" aria-label="Toggle menu">
                <span class="w-6 h-0.5 bg-gray-300 transition-all"></span>
                <span class="w-6 h-0.5 bg-gray-300 transition-all"></span>
                <span class="w-6 h-0.5 bg-gray-300 transition-all"></span>
            </button>
        </nav>
    </div>

    <!-- Mobile Menu -->
    <div class="lg:hidden fixed left-[-100%] top-[64px] w-full shadow-2xl transition-all duration-300 z-40 py-5 overflow-y-auto max-h-[calc(100vh-64px)]"
        id="mobileMenu" style="background: #0f172a;">
        <div class="container mx-auto px-4">
            <!-- Mobile Navigation with Accordion -->
            <ul class="flex flex-col gap-1">

                <!-- Currency Selector Mobile -->
                <li style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">
                    <button class="w-full flex justify-between items-center py-3 text-gray-300 font-medium"
                        onclick="toggleMobileDropdown('currency-dropdown-mobile')">
                        <span><i class="fas fa-coins mr-2 text-indigo-400"></i>Currency</span>
                        <i class="fas fa-chevron-down text-xs transition-transform text-gray-500" id="currency-chevron-mobile"></i>
                    </button>
                    <ul class="pl-4 hidden" id="currency-dropdown-mobile">
                        <li>
                            <div class="py-2 text-gray-400" id="mobile-currency-list">
                                Loading currencies...
                            </div>
                        </li>
                    </ul>
                </li>

                <!-- Domains -->
                <li style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">
                    <a href="{{route('domain-name')}}" class="w-full flex justify-between items-center py-3 text-gray-300 font-medium hover:text-indigo-400 transition-colors">
                        <span><i class="fas fa-globe mr-2 text-indigo-400"></i>Domains</span>
                    </a>
                </li>

                <!-- Hosting Accordion -->
                <li style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">
                    <button class="w-full flex justify-between items-center py-3 text-gray-300 font-medium"
                        onclick="toggleMobileDropdown('hosting-dropdown')">
                        <span><i class="fas fa-server mr-2 text-indigo-400"></i>Cloud Hosting</span>
                        <i class="fas fa-chevron-down text-xs transition-transform text-gray-500" id="hosting-chevron"></i>
                    </button>
                    <ul class="pl-4 hidden" id="hosting-dropdown">
                        <li>
                            <a href="{{ route('hosting.shared') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fas fa-server text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>Shared Hosting</div>
                                    <div class="text-xs text-gray-600 mt-0.5">Perfect for small websites</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('hosting.wordpress') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fab fa-wordpress text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>WordPress Hosting</div>
                                    <div class="text-xs text-gray-600 mt-0.5">Optimized for WordPress</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('hosting.vps') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fas fa-cloud text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>VPS Hosting</div>
                                    <div class="text-xs text-gray-600 mt-0.5">Dedicated resources</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('hosting.dedicated') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fas fa-tachometer-alt text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>Dedicated Hosting</div>
                                    <div class="text-xs text-gray-600 mt-0.5">Full server control</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('hosting.nodejs') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fab fa-node-js text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>Node.js Hosting</div>
                                    <div class="text-xs text-gray-600 mt-0.5">Developer-friendly</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Business Solution Accordion -->
                <li style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">
                    <button class="w-full flex justify-between items-center py-3 text-gray-300 font-medium"
                        onclick="toggleMobileDropdown('business-dropdown')">
                        <span><i class="fas fa-briefcase mr-2 text-indigo-400"></i>Business Solution</span>
                        <i class="fas fa-chevron-down text-xs transition-transform text-gray-500" id="business-chevron"></i>
                    </button>
                    <ul class="pl-4 hidden" id="business-dropdown">
                        <li>
                            <a href="{{ route('hosting.woocommerce') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fab fa-wordpress-simple text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>WooCommerce Hosting</div>
                                    <div class="text-xs text-gray-600 mt-0.5">Optimized for online stores</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('hosting.reseller') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fas fa-users text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>Reseller Hosting</div>
                                    <div class="text-xs text-gray-600 mt-0.5">Start your hosting business</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Development -->
                <li style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">
                    <a href="{{route('development')}}" class="w-full flex justify-between items-center py-3 text-gray-300 font-medium hover:text-indigo-400 transition-colors">
                        <span><i class="fas fa-code mr-2 text-indigo-400"></i>Development</span>
                    </a>
                </li>

                <!-- Help & Resources Accordion -->
                <li style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">
                    <button class="w-full flex justify-between items-center py-3 text-gray-300 font-medium"
                        onclick="toggleMobileDropdown('help-dropdown')">
                        <span><i class="fas fa-life-ring mr-2 text-indigo-400"></i>Support</span>
                        <i class="fas fa-chevron-down text-xs transition-transform text-gray-500" id="help-chevron"></i>
                    </button>
                    <ul class="pl-4 hidden" id="help-dropdown">
                        <li>
                            <a href="{{ route('knowledge-base') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fas fa-book text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>Knowledgebase</div>
                                    <div class="text-xs text-gray-600 mt-0.5">Guides and tutorials</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fas fa-headset text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>Contact Us</div>
                                    <div class="text-xs text-gray-600 mt-0.5">24/7 support</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('articles') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fas fa-newspaper text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>Blog</div>
                                    <div class="text-xs text-gray-600 mt-0.5">News and tips</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('about-us') }}"
                                class="flex items-start py-2.5 text-gray-400 hover:text-indigo-400 transition-colors">
                                <i class="fas fa-info-circle text-indigo-500/60 mt-1 mr-3 w-4"></i>
                                <div>
                                    <div>About Us</div>
                                    <div class="text-xs text-gray-600 mt-0.5">Learn about CloudCareHost</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

            <div class="mt-6 pt-6" style="border-top: 1px solid rgba(55, 65, 81, 0.4);">
                <a href="https://clients.cloudcarehost.com/login"
                    class="block btn-accent px-4 py-3 rounded-lg font-medium text-center">CLIENT
                    AREA</a>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Menu JavaScript -->
<script>
    // Toggle mobile menu
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');
    const bars = mobileMenuButton ? mobileMenuButton.querySelectorAll('span') : [];

    if (mobileMenuButton) {
        mobileMenuButton.addEventListener('click', function () {
            // Toggle menu visibility
            mobileMenu.classList.toggle('left-[-100%]');
            mobileMenu.classList.toggle('left-0');

            // Toggle hamburger icon
            if (mobileMenu.classList.contains('left-0')) {
                bars[0].style.transform = 'translateY(8px) rotate(45deg)';
                bars[1].style.opacity = '0';
                bars[2].style.transform = 'translateY(-8px) rotate(-45deg)';
            } else {
                bars[0].style.transform = '';
                bars[1].style.opacity = '';
                bars[2].style.transform = '';
            }
        });
    }

    // Function to toggle mobile dropdowns
    function toggleMobileDropdown(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        const chevronId = dropdownId.replace('-dropdown', '-chevron').replace('-mobile', '-mobile');
        const chevron = document.getElementById(chevronId);

        if (dropdown) {
            dropdown.classList.toggle('hidden');
        }
        if (chevron) {
            chevron.classList.toggle('rotate-180');
        }
    }

    // Close mobile menu when clicking outside
    document.addEventListener('click', function (event) {
        if (mobileMenu && mobileMenuButton && !mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
            mobileMenu.classList.add('left-[-100%]');
            mobileMenu.classList.remove('left-0');
            if (bars.length) {
                bars[0].style.transform = '';
                bars[1].style.opacity = '';
                bars[2].style.transform = '';
            }
        }
    });

    // ===== Currency Selector =====
    document.addEventListener('DOMContentLoaded', function () {
        fetchCurrencies();

        // Event delegation for currency clicks
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('currency-option')) {
                e.preventDefault();
                setCurrency(e.target.dataset.code, e.target.dataset.symbol);
            }
        });
    });

    // Fetch currencies from API
    async function fetchCurrencies() {
        try {
            const response = await fetch('/api/currencies');
            if (!response.ok) throw new Error('API returned ' + response.status);
            const currencies = await response.json();
            populateCurrencyDropdowns(currencies);
            setCurrentCurrency();
        } catch (error) {
            console.error('Error loading currencies:', error);
            // Fallback: populate with default currencies
            const fallbackCurrencies = [
                {code: 'USD', symbol: '$', name: 'US Dollar'},
                {code: 'EUR', symbol: '€', name: 'Euro'},
                {code: 'AUD', symbol: 'A$', name: 'Australian Dollar'},
                {code: 'INR', symbol: '₹', name: 'Indian Rupee'},
                {code: 'AED', symbol: 'AED', name: 'UAE Dirham'}
            ];
            populateCurrencyDropdowns(fallbackCurrencies);
            setCurrentCurrency();
        }
    }

    // Populate both desktop and mobile currency dropdowns
    function populateCurrencyDropdowns(currencies) {
        const desktopDropdown = document.getElementById('currency-dropdown');
        const mobileDropdown = document.getElementById('mobile-currency-list');

        if (desktopDropdown) {
            desktopDropdown.innerHTML = '';
            currencies.forEach(currency => {
                const option = document.createElement('a');
                option.href = '#';
                option.className = 'block px-4 py-2 text-gray-300 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors currency-option text-sm';
                option.dataset.code = currency.code;
                option.dataset.symbol = currency.symbol;
                option.textContent = `${currency.symbol} ${currency.code}`;
                desktopDropdown.appendChild(option);
            });
        }

        if (mobileDropdown) {
            mobileDropdown.innerHTML = '';
            currencies.forEach(currency => {
                const option = document.createElement('div');
                option.className = 'py-2.5 px-2 text-gray-400 hover:bg-indigo-500/10 hover:text-indigo-400 transition-colors cursor-pointer currency-option rounded-lg';
                option.dataset.code = currency.code;
                option.dataset.symbol = currency.symbol;
                option.textContent = `${currency.symbol} ${currency.code}`;
                mobileDropdown.appendChild(option);
            });
        }
    }

    // Set current currency from localStorage
    function setCurrentCurrency() {
        const savedCurrency = localStorage.getItem('selectedCurrency');
        const savedSymbol = localStorage.getItem('selectedCurrencySymbol');

        if (savedCurrency && savedSymbol) {
            updateCurrencyDisplay(savedCurrency, savedSymbol);
        } else {
            updateCurrencyDisplay('USD', '$');
        }
    }

    // Set currency — redirects with query param, middleware handles session & strips param
    function setCurrency(code, symbol) {
        // Save to localStorage immediately
        localStorage.setItem('selectedCurrency', code);
        localStorage.setItem('selectedCurrencySymbol', symbol);

        // Update display
        updateCurrencyDisplay(code, symbol);

        // Show notification
        showCurrencyNotification(`Currency changed to ${code}`);

        // Redirect with query param. CurrencyMiddleware will catch, save to session, and redirect to clean URL
        const url = new URL(window.location.href);
        url.searchParams.set('currency', code);
        window.location.href = url.toString();
    }

    // Update currency display in header
    function updateCurrencyDisplay(code, symbol) {
        const symbolEl = document.getElementById('current-currency-symbol');
        const codeEl = document.getElementById('current-currency-code');
        if (symbolEl) symbolEl.textContent = symbol;
        if (codeEl) codeEl.textContent = code;
    }

    // Notification toast
    function showCurrencyNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed bottom-4 right-4 px-5 py-3 rounded-xl shadow-2xl z-50 text-sm font-medium transition-all duration-300';
        notification.style.cssText = 'background: linear-gradient(135deg, #4f46e5, #6366f1); color: white;';
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(10px)';
            setTimeout(() => notification.remove(), 300);
        }, 2500);
    }
</script>