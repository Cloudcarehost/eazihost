<header class="site-header bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
    <div class="w-full max-w-[1360px] mx-auto px-4 xl:px-6">
        <nav class="flex items-center justify-between gap-4 py-1.5 md:py-2 min-h-[72px]">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center justify-center shrink-0 ml-4 md:ml-8 xl:ml-16">
                <img src="{{ asset('images/cloudcarehost-logo.jpeg') }}" alt="CloudCareHost Logo"
                    class="h-14 md:h-[64px] w-auto object-contain transform hover:scale-105 transition-transform duration-300 relative -top-2.5">
            </a>

            {{-- Desktop menu --}}
            <ul class="hidden xl:flex flex-1 items-center justify-center gap-1 xl:gap-2 mx-4">
                <li class="relative nav-item">
                    <a href="{{ route('domain-name') }}" class="nav-link">Domain</a>
                </li>

                <li class="relative nav-item group">
                    <button type="button" class="nav-link nav-link-btn">
                        Cloud Hosting
                        <i class="fas fa-chevron-down ml-1 text-[10px] opacity-60"></i>
                    </button>
                    <div class="nav-dropdown">
                        <a href="{{ route('hosting.shared') }}" class="nav-dropdown-item">
                            <i class="fas fa-server text-primary"></i>
                            <span><strong>Shared Hosting</strong><small>Perfect for small websites and
                                    blogs</small></span>
                        </a>
                        <a href="{{ route('hosting.wordpress') }}" class="nav-dropdown-item">
                            <i class="fab fa-wordpress text-primary"></i>
                            <span><strong>WordPress Hosting</strong><small>Optimized for WordPress
                                    performance</small></span>
                        </a>
                        <a href="{{ route('hosting.vps') }}" class="nav-dropdown-item">
                            <i class="fas fa-cloud text-primary"></i>
                            <span><strong>VPS Hosting</strong><small>Dedicated resources for growing
                                    sites</small></span>
                        </a>
                        <a href="{{ route('hosting.dedicated') }}" class="nav-dropdown-item">
                            <i class="fas fa-tachometer-alt text-primary"></i>
                            <span><strong>Dedicated Hosting</strong><small>Full server control for high
                                    traffic</small></span>
                        </a>
                        <a href="{{ route('hosting.nodejs') }}" class="nav-dropdown-item">
                            <i class="fas fa-code text-primary"></i>
                            <span><strong>Node.js Hosting</strong><small>Blazing fast &
                                    developer-friendly</small></span>
                        </a>
                    </div>
                </li>

                <li class="relative nav-item group">
                    <button type="button" class="nav-link nav-link-btn">
                        Business
                        <i class="fas fa-chevron-down ml-1 text-[10px] opacity-60"></i>
                    </button>
                    <div class="nav-dropdown">
                        <a href="{{ route('hosting.woocommerce') }}" class="nav-dropdown-item">
                            <i class="fab fa-wordpress-simple text-primary"></i>
                            <span><strong>WooCommerce Hosting</strong><small>Optimized for online stores</small></span>
                        </a>
                        <a href="{{ route('hosting.reseller') }}" class="nav-dropdown-item">
                            <i class="fas fa-users text-primary"></i>
                            <span><strong>Reseller Hosting</strong><small>Start your own hosting business</small></span>
                        </a>
                    </div>
                </li>

                <li class="relative nav-item flex items-center">
                    <a href="{{ url('/ai-website-builder') }}"
                        class="nav-link font-bold text-gray-900 group-hover:text-primary transition-all flex items-center gap-1.5">
                        <i class="fas fa-magic text-[#0EA5E9]"></i>
                        AI Builder
                        <span
                            class="px-1.5 py-0.5 text-[9px] uppercase tracking-wider text-white bg-[#0EA5E9] rounded-full shadow-sm ml-1">New</span>
                    </a>
                </li>

                <li class="relative nav-item">
                    <a href="{{ route('development') }}" class="nav-link">Development</a>
                </li>

                <li class="relative nav-item group">
                    <button type="button" class="nav-link nav-link-btn">
                        Help
                        <i class="fas fa-chevron-down ml-1 text-[10px] opacity-60"></i>
                    </button>
                    <div class="nav-dropdown">
                        <a href="{{ route('knowledge-base') }}" class="nav-dropdown-item">
                            <i class="fas fa-book text-primary"></i>
                            <span><strong>Knowledgebase</strong><small>Guides, tutorials and FAQs</small></span>
                        </a>
                        <a href="{{ route('contact') }}" class="nav-dropdown-item">
                            <i class="fas fa-headset text-primary"></i>
                            <span><strong>Contact Us</strong><small>24/7 expert support</small></span>
                        </a>
                        <a href="{{ url('/blog/') }}" class="nav-dropdown-item">
                            <i class="fas fa-newspaper text-primary"></i>
                            <span><strong>Blog</strong><small>Latest news and tips</small></span>
                        </a>
                    </div>
                </li>
            </ul>

            {{-- Desktop actions --}}
            <div class="hidden xl:flex items-center gap-3 shrink-0 mr-4 md:mr-8 xl:mr-16">
                <div class="relative nav-item group">
                    <button type="button" class="nav-link nav-link-btn px-2">
                        <span id="current-currency-symbol">$</span>
                        <span class="ml-1" id="current-currency-code">USD</span>
                        <i class="fas fa-chevron-down ml-1 text-[10px] opacity-60"></i>
                    </button>
                    <div class="nav-dropdown nav-dropdown-sm right-0 left-auto">
                        <div class="py-1 max-h-60 overflow-y-auto" id="currency-dropdown"></div>
                    </div>
                </div>
                <a href="https://clients.cloudcarehost.com/login"
                    class="cch-btn whitespace-nowrap px-4 py-2 text-sm rounded-md">Client Area</a>
            </div>

            {{-- Mobile toggle --}}
            <button type="button" class="xl:hidden flex flex-col gap-1.5 p-2" id="mobileMenuButton"
                aria-label="Open menu">
                <span class="w-6 h-0.5 bg-gray-900 transition-all rounded-full"></span>
                <span class="w-6 h-0.5 bg-gray-900 transition-all rounded-full"></span>
                <span class="w-6 h-0.5 bg-gray-900 transition-all rounded-full"></span>
            </button>
        </nav>
    </div>

    {{-- Mobile menu --}}
    <div class="xl:hidden fixed left-[-100%] top-[72px] w-full bg-white border-t border-gray-200 shadow-lg transition-all duration-300 z-40 py-5 overflow-y-auto max-h-[calc(100vh-72px)]"
        id="mobileMenu">
        <div class="container mx-auto px-4">
            <ul class="flex flex-col gap-1">
                <li class="border-b border-gray-100">
                    <a href="{{ route('domain-name') }}"
                        class="block py-3 text-gray-800 font-medium hover:text-primary">Domain</a>
                </li>
                <li class="border-b border-gray-100">
                    <button type="button"
                        class="w-full flex justify-between items-center py-3 text-gray-800 font-medium"
                        onclick="toggleMobileDropdown('hosting-dropdown')">
                        <span>Cloud Hosting</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="hosting-chevron"></i>
                    </button>
                    <ul class="pl-4 pb-2 hidden" id="hosting-dropdown">
                        <li><a href="{{ route('hosting.shared') }}"
                                class="block py-2 text-gray-600 hover:text-primary">Shared Hosting</a></li>
                        <li><a href="{{ route('hosting.wordpress') }}"
                                class="block py-2 text-gray-600 hover:text-primary">WordPress Hosting</a></li>
                        <li><a href="{{ route('hosting.vps') }}"
                                class="block py-2 text-gray-600 hover:text-primary">VPS Hosting</a></li>
                        <li><a href="{{ route('hosting.dedicated') }}"
                                class="block py-2 text-gray-600 hover:text-primary">Dedicated Hosting</a></li>
                        <li><a href="{{ route('hosting.nodejs') }}"
                                class="block py-2 text-gray-600 hover:text-primary">Node.js Hosting</a></li>
                    </ul>
                </li>
                <li class="border-b border-gray-100">
                    <button type="button"
                        class="w-full flex justify-between items-center py-3 text-gray-800 font-medium"
                        onclick="toggleMobileDropdown('business-dropdown')">
                        <span>Business</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="business-chevron"></i>
                    </button>
                    <ul class="pl-4 pb-2 hidden" id="business-dropdown">
                        <li><a href="{{ route('hosting.woocommerce') }}"
                                class="block py-2 text-gray-600 hover:text-primary">WooCommerce Hosting</a></li>
                        <li><a href="{{ route('hosting.reseller') }}"
                                class="block py-2 text-gray-600 hover:text-primary">Reseller Hosting</a></li>
                    </ul>
                </li>
                <li class="border-b border-gray-100">
                    <a href="{{ url('/ai-website-builder') }}"
                        class="flex items-center gap-2 py-3 text-gray-900 font-bold hover:text-[#0EA5E9]">
                        <i class="fas fa-magic text-[#0EA5E9]"></i>
                        <span>AI Builder</span>
                        <span
                            class="px-1.5 py-0.5 text-[9px] uppercase tracking-wider text-white bg-[#0EA5E9] rounded-full shadow-sm">New</span>
                    </a>
                </li>
                <li class="border-b border-gray-100">
                    <a href="{{ route('development') }}"
                        class="block py-3 text-gray-800 font-medium hover:text-primary">Development</a>
                </li>
                <li class="border-b border-gray-100">
                    <button type="button"
                        class="w-full flex justify-between items-center py-3 text-gray-800 font-medium"
                        onclick="toggleMobileDropdown('help-dropdown')">
                        <span>Help</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="help-chevron"></i>
                    </button>
                    <ul class="pl-4 pb-2 hidden" id="help-dropdown">
                        <li><a href="{{ route('knowledge-base') }}"
                                class="block py-2 text-gray-600 hover:text-primary">Knowledgebase</a></li>
                        <li><a href="{{ route('contact') }}"
                                class="block py-2 text-gray-600 hover:text-primary">Contact Us</a></li>
                        <li><a href="{{ url('/blog/') }}"
                                class="block py-2 text-gray-600 hover:text-primary">Blog</a></li>
                    </ul>
                </li>
            </ul>

            <div class="mt-6 pt-6 border-t border-gray-100">
                <p class="text-sm font-bold text-gray-800 mb-2">Currency</p>
                <div class="flex flex-col gap-2 mb-4" id="mobile-currency-dropdown"></div>
                <a href="https://clients.cloudcarehost.com/login"
                    class="block text-center cch-btn px-4 py-3 rounded-lg font-bold">Client Area</a>
            </div>
        </div>
    </div>
</header>

<script>
    /*
     * ============================================================
     * CLOUDCAREHOST CURRENCY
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
