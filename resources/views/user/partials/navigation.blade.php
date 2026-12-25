<header data-theme="light" class="site-header ho-header w-full top-0 left-0 z-[100] sticky bg-white">
    {{-- HostOnce-style dark top announcement bar --}}
    <div data-v2-announcement="true" class="w-full bg-[#262626] border-b border-white/10 min-h-[41px] text-white" role="region" aria-label="Site announcement">
        <div class="max-w-[1920px] mx-auto flex items-center justify-center lg:justify-between px-4 sm:px-8 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] py-2">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 shrink-0 text-white" aria-hidden="true">
                    <path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"></path>
                    <circle cx="7.5" cy="7.5" r=".5" fill="currentColor"></circle>
                </svg>
                <span class="font-medium text-center lg:text-start text-white text-xs lg:text-sm leading-[1.74]">Explore our hosting plans and current offers</span>
            </div>
            <div class="hidden lg:flex items-center gap-4 text-xs text-white/75">
                <a href="{{ route('user.home') }}#plans" class="text-[#caf355] font-semibold hover:underline">See current deals &rarr;</a>
            </div>
        </div>
    </div>

    {{-- Floating rounded-3xl navigation shell --}}
    <div class="w-full max-w-[1920px] mx-auto px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] py-3 lg:pt-4 lg:pb-3">
        <nav class="ho-nav-shell w-full flex items-center gap-5 xl:gap-10 justify-between lg:justify-start px-4 py-3 lg:px-8 lg:py-4">

            {{-- Brand Logo --}}
            <a href="{{ url('/') }}" aria-label="EaziHost home" class="flex items-center gap-2.5 shrink-0 cursor-pointer">
                <img src="{{ asset('images/eazihost-logo.svg') }}" alt="EaziHost"
                    class="h-8 lg:h-9 w-auto object-contain">
            </a>

            {{-- Desktop Menu --}}
            <ul class="hidden lg:flex items-center gap-3 xl:gap-6 m-0 p-0 list-none">
                <li class="relative nav-item group flex items-center">
                    <button type="button" class="nav-link nav-link-btn">
                        <span>Domain</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 ml-1" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="nav-dropdown">
                        <a href="{{ route('domain-name') }}" class="nav-dropdown-item">
                            <i class="fas fa-globe mt-1"></i>
                            <span><strong>Domain Registration</strong><small>Find &amp; register your perfect domain</small></span>
                        </a>
                        <a href="{{ route('ssl') }}" class="nav-dropdown-item">
                            <i class="fas fa-shield-alt mt-1"></i>
                            <span><strong>SSL Certificates</strong><small>Automated HTTPS protection for your site</small></span>
                        </a>
                        <a href="{{ route('website-migration') }}" class="nav-dropdown-item">
                            <i class="fas fa-exchange-alt mt-1"></i>
                            <span><strong>Free Website Migration</strong><small>Seamless transfer handled by experts</small></span>
                        </a>
                    </div>
                </li>

                <li class="relative nav-item group flex items-center">
                    <button type="button" class="nav-link nav-link-btn">
                        <span>Hosting</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 ml-1" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="nav-dropdown">
                        <a href="{{ route('hosting.shared') }}" class="nav-dropdown-item">
                            <i class="fas fa-server mt-1"></i>
                            <span><strong>Shared Hosting</strong><small>Fast, reliable hosting for everyday sites</small></span>
                        </a>
                        <a href="{{ route('hosting.wordpress') }}" class="nav-dropdown-item">
                            <i class="fab fa-wordpress mt-1"></i>
                            <span><strong>WordPress Hosting</strong><small>Managed performance for WordPress sites</small></span>
                        </a>
                        <a href="{{ route('hosting.vps') }}" class="nav-dropdown-item">
                            <i class="fas fa-cloud mt-1"></i>
                            <span><strong>VPS Hosting</strong><small>Isolated resources for growing projects</small></span>
                        </a>
                        <a href="{{ route('hosting.dedicated') }}" class="nav-dropdown-item">
                            <i class="fas fa-microchip mt-1"></i>
                            <span><strong>Dedicated Hosting</strong><small>Maximum control &amp; bare-metal speed</small></span>
                        </a>
                        <a href="{{ route('hosting.woocommerce') }}" class="nav-dropdown-item">
                            <i class="fab fa-wordpress-simple mt-1"></i>
                            <span><strong>WooCommerce Hosting</strong><small>Built for high-converting online stores</small></span>
                        </a>
                        <a href="{{ route('hosting.nodejs') }}" class="nav-dropdown-item">
                            <i class="fas fa-code mt-1"></i>
                            <span><strong>Node.js Hosting</strong><small>Modern developer-ready runtime</small></span>
                        </a>
                        <a href="{{ route('hosting.reseller') }}" class="nav-dropdown-item">
                            <i class="fas fa-users mt-1"></i>
                            <span><strong>Reseller Hosting</strong><small>Launch and manage client hosting</small></span>
                        </a>
                    </div>
                </li>

                <li class="relative nav-item group flex items-center">
                    <button type="button" class="nav-link nav-link-btn">
                        <span>AI Services</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 ml-1" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="nav-dropdown">
                        <a href="{{ route('ai-builder') }}" class="nav-dropdown-item">
                            <i class="fas fa-magic mt-1"></i>
                            <span><strong>AI Website Builder</strong><small>Build your website in minutes with AI</small></span>
                        </a>
                        <a href="{{ route('development') }}" class="nav-dropdown-item">
                            <i class="fas fa-laptop-code mt-1"></i>
                            <span><strong>Custom Development</strong><small>Tailored web engineering &amp; setups</small></span>
                        </a>
                        <a href="{{ route('backups-security') }}" class="nav-dropdown-item">
                            <i class="fas fa-lock mt-1"></i>
                            <span><strong>Backups &amp; Security</strong><small>Proactive monitoring and daily backups</small></span>
                        </a>
                    </div>
                </li>
            </ul>

            {{-- Desktop Right Actions --}}
            <div class="hidden lg:flex items-center gap-2.5 ms-auto shrink-0">
                <div class="relative nav-item group flex items-center">
                    <button type="button" class="nav-link nav-link-btn">
                        <span>Support</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 ml-1" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="nav-dropdown right-0 left-auto">
                        <a href="{{ route('knowledge-base') }}" class="nav-dropdown-item">
                            <i class="fas fa-book mt-1"></i>
                            <span><strong>Knowledge Base</strong><small>Guides, tutorials and FAQs</small></span>
                        </a>
                        <a href="{{ route('blog') }}" class="nav-dropdown-item">
                            <i class="fas fa-newspaper mt-1"></i>
                            <span><strong>Blog</strong><small>Latest insights and hosting tips</small></span>
                        </a>
                        <a href="{{ route('contact') }}" class="nav-dropdown-item">
                            <i class="fas fa-headset mt-1"></i>
                            <span><strong>Contact Us</strong><small>24/7 expert human support</small></span>
                        </a>
                        <a href="{{ route('about-us') }}" class="nav-dropdown-item">
                            <i class="fas fa-building mt-1"></i>
                            <span><strong>About Us</strong><small>Meet the EaziHost team</small></span>
                        </a>
                    </div>
                </div>

                <div class="relative nav-item group">
                    <button type="button" class="nav-link nav-link-btn px-2.5 text-sm">
                        <span id="current-currency-symbol">$</span>
                        <span class="ml-1" id="current-currency-code">USD</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 ml-1 opacity-60" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="nav-dropdown nav-dropdown-sm right-0 left-auto">
                        <div class="py-1 max-h-60 overflow-y-auto" id="currency-dropdown"></div>
                    </div>
                </div>

                <a href="{{ route('ai-builder') }}"
                    class="min-h-[42px] font-bold text-sm xl:text-base leading-[1.11] flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl cursor-pointer transition-transform duration-200 hover:scale-105 bg-[#2020200a] text-[#262626] whitespace-nowrap">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M15.6539 7.51188C16.1154 7.57843 16.1154 8.42156 15.6539 8.48811C10.6462 9.21071 9.21071 10.6462 8.48811 15.6539C8.42156 16.1154 7.57843 16.1154 7.51188 15.6539C6.78928 10.6462 5.35371 9.21071 0.346119 8.48811C-0.115373 8.42156 -0.115373 7.57843 0.346119 7.51188C5.35371 6.78928 6.78928 5.35371 7.51188 0.346119C7.57843 -0.115373 8.42156 -0.115373 8.48811 0.346119C9.21071 5.35371 10.6462 6.78928 15.6539 7.51188Z" fill="#23BA3A"/>
                    </svg>
                    <span>AI Builder</span>
                </a>

                <a href="https://clients.cloudcarehost.com/login"
                    class="min-h-[42px] font-bold text-sm xl:text-base leading-[1.11] flex items-center justify-center gap-1 py-2.5 px-4 rounded-xl cursor-pointer transition-transform duration-200 hover:scale-105 bg-[#262626] text-white whitespace-nowrap">
                    Account Login
                </a>
            </div>

            {{-- Mobile Toggle --}}
            <button type="button" class="lg:hidden flex flex-col gap-1.5 p-2 text-[#262626]" id="mobileMenuButton"
                aria-label="Open menu">
                <span class="w-6 h-0.5 bg-[#262626] transition-all rounded-full"></span>
                <span class="w-6 h-0.5 bg-[#262626] transition-all rounded-full"></span>
                <span class="w-6 h-0.5 bg-[#262626] transition-all rounded-full"></span>
            </button>
        </nav>
    </div>

    {{-- Mobile menu --}}
    <div class="lg:hidden fixed left-[-100%] top-[108px] w-full bg-white border-t border-gray-200 shadow-xl transition-all duration-300 z-40 py-5 overflow-y-auto max-h-[calc(100vh-108px)]"
        id="mobileMenu">
        <div class="container mx-auto px-5">
            <ul class="flex flex-col gap-1">
                <li class="border-b border-gray-100">
                    <a href="{{ route('domain-name') }}"
                        class="block py-3 text-[#262626] font-medium hover:text-[#3e6b03]">Domain</a>
                </li>
                <li class="border-b border-gray-100">
                    <button type="button"
                        class="w-full flex justify-between items-center py-3 text-[#262626] font-medium"
                        onclick="toggleMobileDropdown('hosting-dropdown')">
                        <span>Hosting</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="hosting-chevron"></i>
                    </button>
                    <ul class="pl-4 pb-2 hidden" id="hosting-dropdown">
                        <li><a href="{{ route('hosting.shared') }}" class="block py-2 text-[#555555] hover:text-[#262626]">Shared Hosting</a></li>
                        <li><a href="{{ route('hosting.wordpress') }}" class="block py-2 text-[#555555] hover:text-[#262626]">WordPress Hosting</a></li>
                        <li><a href="{{ route('hosting.vps') }}" class="block py-2 text-[#555555] hover:text-[#262626]">VPS Hosting</a></li>
                        <li><a href="{{ route('hosting.dedicated') }}" class="block py-2 text-[#555555] hover:text-[#262626]">Dedicated Hosting</a></li>
                        <li><a href="{{ route('hosting.woocommerce') }}" class="block py-2 text-[#555555] hover:text-[#262626]">WooCommerce Hosting</a></li>
                        <li><a href="{{ route('hosting.nodejs') }}" class="block py-2 text-[#555555] hover:text-[#262626]">Node.js Hosting</a></li>
                        <li><a href="{{ route('hosting.reseller') }}" class="block py-2 text-[#555555] hover:text-[#262626]">Reseller Hosting</a></li>
                    </ul>
                </li>
                <li class="border-b border-gray-100">
                    <button type="button"
                        class="w-full flex justify-between items-center py-3 text-[#262626] font-medium"
                        onclick="toggleMobileDropdown('business-dropdown')">
                        <span>AI Services</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="business-chevron"></i>
                    </button>
                    <ul class="pl-4 pb-2 hidden" id="business-dropdown">
                        <li><a href="{{ route('ai-builder') }}" class="block py-2 text-[#555555] hover:text-[#262626]">AI Website Builder</a></li>
                        <li><a href="{{ route('development') }}" class="block py-2 text-[#555555] hover:text-[#262626]">Development</a></li>
                        <li><a href="{{ route('backups-security') }}" class="block py-2 text-[#555555] hover:text-[#262626]">Backups &amp; Security</a></li>
                    </ul>
                </li>
                <li class="border-b border-gray-100">
                    <button type="button"
                        class="w-full flex justify-between items-center py-3 text-[#262626] font-medium"
                        onclick="toggleMobileDropdown('help-dropdown')">
                        <span>Support</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="help-chevron"></i>
                    </button>
                    <ul class="pl-4 pb-2 hidden" id="help-dropdown">
                        <li><a href="{{ route('knowledge-base') }}" class="block py-2 text-[#555555] hover:text-[#262626]">Knowledge Base</a></li>
                        <li><a href="{{ route('blog') }}" class="block py-2 text-[#555555] hover:text-[#262626]">Blog</a></li>
                        <li><a href="{{ route('contact') }}" class="block py-2 text-[#555555] hover:text-[#262626]">Contact Us</a></li>
                    </ul>
                </li>
            </ul>

            <div class="mt-6 pt-5 border-t border-gray-100 flex flex-col gap-3">
                <p class="text-sm font-bold text-[#262626]">Currency</p>
                <div class="flex flex-col gap-2 mb-2" id="mobile-currency-dropdown"></div>
                <a href="{{ route('ai-builder') }}"
                    class="block text-center bg-[#caf355] text-[#262626] px-4 py-3 rounded-xl font-bold">AI Builder</a>
                <a href="https://clients.cloudcarehost.com/login"
                    class="block text-center bg-[#262626] text-white px-4 py-3 rounded-xl font-bold">Account Login</a>
            </div>
        </div>
    </div>
</header>

<script>
    /*
     * ============================================================
     * EAZIHOST CURRENCY
     * ============================================================
     *
     * FRONTEND CHANGE:
     *
     * 1. Check localStorage first.
     * 2. If a currency is already stored, do NOT call countries.dev.
     * 3. If there is no saved currency, call countries.dev/ip once.
     * 4. Save country + detected currency in localStorage.
     * 5. Manual selection overwrites the automatic preference.
     * 6. Manual selection reloads the page so every page component
     *    uses the new saved currency.
     *
     * Shared promise:
     *
     *     window.cchCurrencyReady
     *
     * The homepage uses this promise so countries.dev is not called
     * a second time.
     */

    document.addEventListener(
        'DOMContentLoaded',
        function() {

            const mobileMenuButton =
                document.getElementById(
                    'mobileMenuButton'
                );

            const mobileMenu =
                document.getElementById(
                    'mobileMenu'
                );

            const bars =
                mobileMenuButton ?
                mobileMenuButton.querySelectorAll(
                    'span'
                ) : [];


            /*
             * Mobile menu behavior is unchanged.
             */
            if (
                mobileMenuButton &&
                mobileMenu
            ) {

                mobileMenuButton.addEventListener(
                    'click',
                    function(e) {

                        e.stopPropagation();

                        mobileMenu.classList.toggle(
                            'left-[-100%]'
                        );

                        mobileMenu.classList.toggle(
                            'left-0'
                        );

                        if (
                            mobileMenu.classList.contains(
                                'left-0'
                            )
                        ) {

                            if (bars[0]) {
                                bars[0].style.transform =
                                    'translateY(8px) rotate(45deg)';
                            }

                            if (bars[1]) {
                                bars[1].style.opacity =
                                    '0';
                            }

                            if (bars[2]) {
                                bars[2].style.transform =
                                    'translateY(-8px) rotate(-45deg)';
                            }

                        } else {

                            if (bars[0]) {
                                bars[0].style.transform =
                                    '';
                            }

                            if (bars[1]) {
                                bars[1].style.opacity =
                                    '';
                            }

                            if (bars[2]) {
                                bars[2].style.transform =
                                    '';
                            }
                        }
                    }
                );


                document.addEventListener(
                    'click',
                    function(event) {

                        if (
                            !mobileMenu.classList.contains(
                                'left-[-100%]'
                            )
                        ) {

                            if (
                                !mobileMenu.contains(
                                    event.target
                                ) &&
                                !mobileMenuButton.contains(
                                    event.target
                                )
                            ) {

                                mobileMenu.classList.add(
                                    'left-[-100%]'
                                );

                                mobileMenu.classList.remove(
                                    'left-0'
                                );

                                if (bars[0]) {
                                    bars[0].style.transform =
                                        '';
                                }

                                if (bars[1]) {
                                    bars[1].style.opacity =
                                        '';
                                }

                                if (bars[2]) {
                                    bars[2].style.transform =
                                        '';
                                }
                            }
                        }
                    }
                );
            }


            /*
             * Currency dropdown click handling.
             */
            document.addEventListener(
                'click',
                function(e) {

                    const option =
                        e.target.closest(
                            '.currency-option'
                        );

                    if (!option) {
                        return;
                    }

                    e.preventDefault();

                    setCurrency(
                        option.dataset.code
                    );
                }
            );


            /*
             * Populate the dropdown and initialize the currency.
             */
            fetchCurrencies();
        }
    );


    /*
     * ============================================================
     * MOBILE DROPDOWN
     * ============================================================
     */
    window.toggleMobileDropdown = function(
        dropdownId
    ) {

        const dropdown =
            document.getElementById(
                dropdownId
            );

        if (!dropdown) {
            return;
        }

        const chevronId =
            dropdownId.replace(
                '-dropdown',
                '-chevron'
            );

        const chevron =
            document.getElementById(
                chevronId
            );

        dropdown.classList.toggle(
            'hidden'
        );

        if (chevron) {
            chevron.classList.toggle(
                'rotate-180'
            );
        }
    };


    /*
     * ============================================================
     * FALLBACK CURRENCIES
     * ============================================================
     */
    const FALLBACK_CURRENCIES = [{
            code: 'USD',
            symbol: '$',
            name: 'US Dollar'
        },
        {
            code: 'EUR',
            symbol: '€',
            name: 'Euro'
        },
        {
            code: 'INR',
            symbol: '₹',
            name: 'Indian Rupee'
        },
        {
            code: 'AUD',
            symbol: 'A$',
            name: 'Australian Dollar'
        },
        {
            code: 'AED',
            symbol: 'AED',
            name: 'UAE Dirham'
        }
    ];


    /*
     * ============================================================
     * CURRENCY DROPDOWN
     * ============================================================
     */
    function populateCurrencies(data) {

        const dropdown =
            document.getElementById(
                'currency-dropdown'
            );

        if (dropdown) {
            dropdown.innerHTML = '';
        }

        const mDropdown =
            document.getElementById(
                'mobile-currency-dropdown'
            );

        if (mDropdown) {
            mDropdown.innerHTML = '';
        }


        data.forEach(
            currency => {

                if (dropdown) {

                    const option =
                        document.createElement(
                            'a'
                        );

                    option.href = '#';

                    option.className =
                        'block px-4 py-2 text-gray-700 hover:bg-sky-50 hover:text-primary transition-colors cursor-pointer currency-option';

                    option.dataset.code =
                        currency.code;

                    option.textContent =
                        `${currency.symbol} ${currency.code} - ${currency.name}`;

                    dropdown.appendChild(
                        option
                    );
                }


                if (mDropdown) {

                    const mOption =
                        document.createElement(
                            'a'
                        );

                    mOption.href = '#';

                    mOption.className =
                        'block px-3 py-2 text-gray-700 hover:bg-sky-50 border border-gray-100 rounded-lg cursor-pointer currency-option text-sm';

                    mOption.dataset.code =
                        currency.code;

                    mOption.innerHTML =
                        `<span class="font-bold text-primary">${currency.symbol}</span> ${currency.code} - ${currency.name}`;

                    mDropdown.appendChild(
                        mOption
                    );
                }
            }
        );
    }


    /*
     * ============================================================
     * CURRENCIES FROM OUR LOCAL API
     * ============================================================
     */
    async function fetchCurrencies() {

        try {

            const response =
                await fetch(
                    '{{ route('api.currencies') }}', {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

            if (!response.ok) {
                throw new Error(
                    'Currency API unavailable'
                );
            }

            const data =
                await response.json();

            populateCurrencies(data);

            /*
             * FRONTEND CHANGE:
             *
             * Resolve the shared promise from the navigation itself.
             * This allows the homepage to wait for the same currency
             * decision without making another countries.dev request.
             */
            window.cchCurrencyReady =
                initializeCurrency(data);

            const code =
                await window.cchCurrencyReady;

            /*
             * FRONTEND CHANGE:
             *
             * Tell other components, including the homepage pricing
             * section, that the currency is ready.
             */
            window.dispatchEvent(
                new CustomEvent(
                    'cch:currency-ready', {
                        detail: {
                            code: code
                        }
                    }
                )
            );

            return code;

        } catch (error) {

            console.error(
                'Unable to load currencies:',
                error
            );

            populateCurrencies(
                FALLBACK_CURRENCIES
            );

            window.cchCurrencyReady =
                initializeCurrency(
                    FALLBACK_CURRENCIES
                );

            const code =
                await window.cchCurrencyReady;

            window.dispatchEvent(
                new CustomEvent(
                    'cch:currency-ready', {
                        detail: {
                            code: code
                        }
                    }
                )
            );

            return code;
        }
    }


    /*
     * ============================================================
     * CURRENCY INITIALIZATION
     * ============================================================
     */
    async function initializeCurrency(
        currencies
    ) {

        /*
         * FRONTEND CHANGE:
         *
         * Manual OR automatic preference already exists.
         * Use it immediately.
         *
         * countries.dev is NOT called again.
         */
        const storedCurrency =
            localStorage.getItem(
                'cch_currency'
            );

        if (storedCurrency) {

            const found =
                currencies.find(
                    currency =>
                    currency.code ===
                    storedCurrency
                );

            if (found) {

                updateCurrencyIndicator(
                    found.code,
                    found.symbol
                );

                return found.code;
            }
        }


        /*
         * No currency exists yet.
         *
         * Detect the visitor once.
         */
        return detectCurrencyFromCountry(
            currencies
        );
    }


    /*
     * ============================================================
     * COUNTRIES.DEV
     * ============================================================
     */
    async function detectCurrencyFromCountry(
        currencies
    ) {

        try {

            /*
             * FRONTEND CHANGE:
             * First-visit IP/country detection.
             *
             * Only this function calls countries.dev.
             */
            const response =
                await fetch(
                    'https://countries.dev/ip', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

            if (!response.ok) {
                throw new Error(
                    'countries.dev request failed'
                );
            }

            const data =
                await response.json();

            const countryCode =
                data.countryCode ||
                data.country?.alpha2Code ||
                null;

            let detectedCurrency =
                data.country?.currencies?.[0]?.code ||
                null;

            /*
             * FRONTEND CHANGE:
             *
             * For now, visitors from the Europe region should use EUR,
             * regardless of the country's primary currency returned by
             * countries.dev.
             *
             * All other regions keep the existing currency detection logic.
             */
            const region =
                data.country?.region || '';

            if (
                String(region).toLowerCase() ===
                'europe'
            ) {
                detectedCurrency = 'EUR';
            }


            if (countryCode) {

                localStorage.setItem(
                    'cch_country_code',
                    countryCode
                );
            }


            const supportedCurrency =
                currencies.find(
                    currency =>
                    currency.code ===
                    detectedCurrency
                );


            if (!supportedCurrency) {

                /*
                 * Unsupported currency:
                 * use USD on this visit but don't save a false
                 * automatic preference.
                 */
                updateCurrencyIndicator(
                    'USD',
                    '$'
                );

                return 'USD';
            }


            /*
             * FRONTEND CHANGE:
             * Save the detected currency.
             */
            localStorage.setItem(
                'cch_currency',
                supportedCurrency.code
            );

            localStorage.setItem(
                'cch_currency_source',
                'auto'
            );


            updateCurrencyIndicator(
                supportedCurrency.code,
                supportedCurrency.symbol
            );


            /*
             * FRONTEND CHANGE:
             *
             * First-visit currency uses the stable page-reload flow.
             *
             * 1. Save detected currency in localStorage.
             * 2. Synchronize Laravel session.
             * 3. Reload the page once.
             *
             * The homepage will then render/load using the saved currency.
             * On subsequent visits countries.dev is skipped because
             * cch_currency already exists in localStorage.
             */
            syncCurrencyWithServer(
                supportedCurrency.code,
                true
            );


            return supportedCurrency.code;

        } catch (error) {

            console.error(
                'Unable to detect currency:',
                error
            );

            updateCurrencyIndicator(
                'USD',
                '$'
            );

            return 'USD';
        }
    }


    /*
     * ============================================================
     * UPDATE NAV CURRENCY INDICATOR
     * ============================================================
     */
    function updateCurrencyIndicator(
        code,
        symbol = ''
    ) {

        const symbolEl =
            document.getElementById(
                'current-currency-symbol'
            );

        const codeEl =
            document.getElementById(
                'current-currency-code'
            );


        if (symbolEl) {

            symbolEl.textContent =
                symbol || code;
        }


        if (codeEl) {

            codeEl.textContent =
                code;
        }
    }


    /*
     * ============================================================
     * MANUAL CURRENCY SELECTION
     * ============================================================
     */
    function setCurrency(code) {

        if (!code) {
            return;
        }

        code =
            String(code).toUpperCase();


        /*
         * FRONTEND CHANGE:
         *
         * Manual selection has priority over automatic detection.
         *
         * Save BEFORE reload so the homepage immediately knows
         * which currency to request.
         */
        localStorage.setItem(
            'cch_currency',
            code
        );

        localStorage.setItem(
            'cch_currency_source',
            'manual'
        );


        /*
         * Update the visible selector immediately.
         */
        const option =
            document.querySelector(
                `.currency-option[data-code="${code}"]`
            );

        if (option) {

            const symbol =
                option.textContent
                .trim()
                .split(/\s+/)[0];

            updateCurrencyIndicator(
                code,
                symbol
            );
        }


        /*
         * Keep the existing Laravel session compatible with the
         * rest of the website.
         *
         * The page is reloaded after the request completes.
         */
        syncCurrencyWithServer(
            code,
            true
        );
    }


    /*
     * ============================================================
     * SERVER SESSION COMPATIBILITY
     * ============================================================
     */
    function syncCurrencyWithServer(
        code,
        reloadAfter = false
    ) {

        const metaTag =
            document.querySelector(
                'meta[name="csrf-token"]'
            );


        /*
         * If this layout/page has no CSRF token, localStorage still
         * contains the authoritative frontend preference.
         */
        if (!metaTag) {

            if (reloadAfter) {
                window.location.reload();
            }

            return Promise.resolve();
        }


        return fetch(
                '{{ route('api.currency.set') }}', {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',

                        'X-CSRF-TOKEN': metaTag.content,

                        'Accept': 'application/json'
                    },

                    body: JSON.stringify({
                        code: code
                    })
                }
            )
            .then(response => response.json())
            .then(data => {

                /*
                 * FRONTEND CHANGE:
                 *
                 * Manual selection always re-renders the page.
                 * localStorage has already been updated.
                 */
                if (reloadAfter) {

                    window.location.reload();
                }

                return data;
            })
            .catch(error => {

                console.error(
                    'Error syncing currency:',
                    error
                );

                /*
                 * Even if the compatibility session request fails,
                 * the localStorage preference is valid for the frontend.
                 */
                if (reloadAfter) {

                    window.location.reload();
                }
            });
    }
</script>
