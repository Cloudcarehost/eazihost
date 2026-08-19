<header class="site-header bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
    <div class="container max-w-screen-xl mx-auto px-4">
        <nav class="flex items-center justify-between gap-4 py-4 min-h-[72px]">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center shrink-0 gap-3">
                <div class="w-11 h-11 rounded-2xl flex items-center justify-center bg-primary shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="white" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7 18a5 5 0 010-10 6.5 6.5 0 0112.5 1.5A4.5 4.5 0 0119 18H7z" />
                        <path d="M9 20h6M12 16v8" stroke="white" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="leading-tight">
                    <div class="text-xl font-extrabold font-poppins text-primary">CloudCare</div>
                    <div class="text-xs tracking-widest text-gray-900 font-bold font-poppins uppercase">Host</div>
                </div>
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
                            <span><strong>Shared Hosting</strong><small>Perfect for small websites and blogs</small></span>
                        </a>
                        <a href="{{ route('hosting.wordpress') }}" class="nav-dropdown-item">
                            <i class="fab fa-wordpress text-primary"></i>
                            <span><strong>WordPress Hosting</strong><small>Optimized for WordPress performance</small></span>
                        </a>
                        <a href="{{ route('hosting.vps') }}" class="nav-dropdown-item">
                            <i class="fas fa-cloud text-primary"></i>
                            <span><strong>VPS Hosting</strong><small>Dedicated resources for growing sites</small></span>
                        </a>
                        <a href="{{ route('hosting.dedicated') }}" class="nav-dropdown-item">
                            <i class="fas fa-tachometer-alt text-primary"></i>
                            <span><strong>Dedicated Hosting</strong><small>Full server control for high traffic</small></span>
                        </a>
                        <a href="{{ route('hosting.nodejs') }}" class="nav-dropdown-item">
                            <i class="fas fa-code text-primary"></i>
                            <span><strong>Node.js Hosting</strong><small>Blazing fast & developer-friendly</small></span>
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
                    <a href="{{ route('ai-builder') }}" class="nav-link font-bold text-gray-900 group-hover:text-primary transition-all flex items-center gap-1.5">
                        <i class="fas fa-magic text-[#0EA5E9]"></i> 
                        AI Builder
                        <span class="px-1.5 py-0.5 text-[9px] uppercase tracking-wider text-white bg-[#0EA5E9] rounded-full shadow-sm ml-1">New</span>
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
                        <a href="{{ route('blog') }}" class="nav-dropdown-item">
                            <i class="fas fa-newspaper text-primary"></i>
                            <span><strong>Blog</strong><small>Latest news and tips</small></span>
                        </a>
                    </div>
                </li>
            </ul>

            {{-- Desktop actions --}}
            <div class="hidden xl:flex items-center gap-3 shrink-0">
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
                <a href="https://clients.cloudcarehost.com/login" class="cch-btn whitespace-nowrap px-4 py-2 text-sm rounded-md">Client Area</a>
            </div>

            {{-- Mobile toggle --}}
            <button type="button" class="xl:hidden flex flex-col gap-1.5 p-2" id="mobileMenuButton" aria-label="Open menu">
                <span class="w-6 h-0.5 bg-gray-900 transition-all rounded-full"></span>
                <span class="w-6 h-0.5 bg-gray-900 transition-all rounded-full"></span>
                <span class="w-6 h-0.5 bg-gray-900 transition-all rounded-full"></span>
            </button>
        </nav>
    </div>

    {{-- Mobile menu --}}
    <div class="xl:hidden fixed left-[-100%] top-[72px] w-full bg-white border-t border-gray-200 shadow-lg transition-all duration-300 z-40 py-5 overflow-y-auto max-h-[calc(100vh-72px)]" id="mobileMenu">
        <div class="container mx-auto px-4">
            <ul class="flex flex-col gap-1">
                <li class="border-b border-gray-100">
                    <a href="{{ route('domain-name') }}" class="block py-3 text-gray-800 font-medium hover:text-primary">Domain</a>
                </li>
                <li class="border-b border-gray-100">
                    <button type="button" class="w-full flex justify-between items-center py-3 text-gray-800 font-medium" onclick="toggleMobileDropdown('hosting-dropdown')">
                        <span>Cloud Hosting</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="hosting-chevron"></i>
                    </button>
                    <ul class="pl-4 pb-2 hidden" id="hosting-dropdown">
                        <li><a href="{{ route('hosting.shared') }}" class="block py-2 text-gray-600 hover:text-primary">Shared Hosting</a></li>
                        <li><a href="{{ route('hosting.wordpress') }}" class="block py-2 text-gray-600 hover:text-primary">WordPress Hosting</a></li>
                        <li><a href="{{ route('hosting.vps') }}" class="block py-2 text-gray-600 hover:text-primary">VPS Hosting</a></li>
                        <li><a href="{{ route('hosting.dedicated') }}" class="block py-2 text-gray-600 hover:text-primary">Dedicated Hosting</a></li>
                        <li><a href="{{ route('hosting.nodejs') }}" class="block py-2 text-gray-600 hover:text-primary">Node.js Hosting</a></li>
                    </ul>
                </li>
                <li class="border-b border-gray-100">
                    <button type="button" class="w-full flex justify-between items-center py-3 text-gray-800 font-medium" onclick="toggleMobileDropdown('business-dropdown')">
                        <span>Business</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="business-chevron"></i>
                    </button>
                    <ul class="pl-4 pb-2 hidden" id="business-dropdown">
                        <li><a href="{{ route('hosting.woocommerce') }}" class="block py-2 text-gray-600 hover:text-primary">WooCommerce Hosting</a></li>
                        <li><a href="{{ route('hosting.reseller') }}" class="block py-2 text-gray-600 hover:text-primary">Reseller Hosting</a></li>
                    </ul>
                </li>
                <li class="border-b border-gray-100">
                    <a href="{{ route('ai-builder') }}" class="flex items-center gap-2 py-3 text-gray-900 font-bold hover:text-[#0EA5E9]">
                        <i class="fas fa-magic text-[#0EA5E9]"></i>
                        <span>AI Builder</span>
                        <span class="px-1.5 py-0.5 text-[9px] uppercase tracking-wider text-white bg-[#0EA5E9] rounded-full shadow-sm">New</span>
                    </a>
                </li>
                <li class="border-b border-gray-100">
                    <a href="{{ route('development') }}" class="block py-3 text-gray-800 font-medium hover:text-primary">Development</a>
                </li>
                <li class="border-b border-gray-100">
                    <button type="button" class="w-full flex justify-between items-center py-3 text-gray-800 font-medium" onclick="toggleMobileDropdown('help-dropdown')">
                        <span>Help</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="help-chevron"></i>
                    </button>
                    <ul class="pl-4 pb-2 hidden" id="help-dropdown">
                        <li><a href="{{ route('knowledge-base') }}" class="block py-2 text-gray-600 hover:text-primary">Knowledgebase</a></li>
                        <li><a href="{{ route('contact') }}" class="block py-2 text-gray-600 hover:text-primary">Contact Us</a></li>
                        <li><a href="{{ route('blog') }}" class="block py-2 text-gray-600 hover:text-primary">Blog</a></li>
                    </ul>
                </li>
            </ul>

            <div class="mt-6 pt-6 border-t border-gray-100">
                <p class="text-sm font-bold text-gray-800 mb-2">Currency</p>
                <div class="flex flex-col gap-2 mb-4" id="mobile-currency-dropdown"></div>
                <a href="https://clients.cloudcarehost.com/login" class="block text-center cch-btn px-4 py-3 rounded-lg font-bold">Client Area</a>
            </div>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');
    const bars = mobileMenuButton ? mobileMenuButton.querySelectorAll('span') : [];

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function (e) {
            e.stopPropagation();
            mobileMenu.classList.toggle('left-[-100%]');
            mobileMenu.classList.toggle('left-0');

            if (mobileMenu.classList.contains('left-0')) {
                if (bars[0]) bars[0].style.transform = 'translateY(8px) rotate(45deg)';
                if (bars[1]) bars[1].style.opacity = '0';
                if (bars[2]) bars[2].style.transform = 'translateY(-8px) rotate(-45deg)';
            } else {
                if (bars[0]) bars[0].style.transform = '';
                if (bars[1]) bars[1].style.opacity = '';
                if (bars[2]) bars[2].style.transform = '';
            }
        });

        document.addEventListener('click', function (event) {
            if (!mobileMenu.classList.contains('left-[-100%]')) {
                if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                    mobileMenu.classList.add('left-[-100%]');
                    mobileMenu.classList.remove('left-0');
                    if (bars[0]) bars[0].style.transform = '';
                    if (bars[1]) bars[1].style.opacity = '';
                    if (bars[2]) bars[2].style.transform = '';
                }
            }
        });
    }

    document.addEventListener('click', function (e) {
        const option = e.target.closest('.currency-option');
        if (option) {
            e.preventDefault();
            setCurrency(option.dataset.code);
        }
    });

    fetchCurrencies();
});

window.toggleMobileDropdown = function (dropdownId) {
    const dropdown = document.getElementById(dropdownId);
    if (!dropdown) return;

    const chevronId = dropdownId.replace('-dropdown', '-chevron');
    const chevron = document.getElementById(chevronId);

    dropdown.classList.toggle('hidden');
    if (chevron) chevron.classList.toggle('rotate-180');
};

const FALLBACK_CURRENCIES = [
    { code: 'USD', symbol: '$', name: 'US Dollar' },
    { code: 'EUR', symbol: '€', name: 'Euro' },
    { code: 'GBP', symbol: '£', name: 'British Pound' },
    { code: 'INR', symbol: '₹', name: 'Indian Rupee' },
    { code: 'AUD', symbol: 'A$', name: 'Australian Dollar' },
    { code: 'CAD', symbol: 'C$', name: 'Canadian Dollar' },
];

function populateCurrencies(data) {
    const dropdown = document.getElementById('currency-dropdown');
    if (dropdown) dropdown.innerHTML = '';
    const mDropdown = document.getElementById('mobile-currency-dropdown');
    if (mDropdown) mDropdown.innerHTML = '';

    data.forEach(currency => {
        if (dropdown) {
            const option = document.createElement('a');
            option.href = '#';
            option.className = 'block px-4 py-2 text-gray-700 hover:bg-sky-50 hover:text-primary transition-colors cursor-pointer currency-option';
            option.dataset.code = currency.code;
            option.textContent = currency.symbol + ' ' + currency.code + ' - ' + currency.name;
            dropdown.appendChild(option);
        }
        if (mDropdown) {
            const mOption = document.createElement('a');
            mOption.href = '#';
            mOption.className = 'block px-3 py-2 text-gray-700 hover:bg-sky-50 border border-gray-100 rounded-lg cursor-pointer currency-option text-sm';
            mOption.dataset.code = currency.code;
            mOption.innerHTML = '<span class="font-bold text-primary">' + currency.symbol + '</span> ' + currency.code + ' - ' + currency.name;
            mDropdown.appendChild(mOption);
        }
    });
    fetchCurrentCurrency();
}

function fetchCurrencies() {
    fetch('{{ route('api.currencies') }}')
        .then(response => {
            if (!response.ok) throw new Error('API unavailable');
            return response.json();
        })
        .then(data => populateCurrencies(data))
        .catch(() => populateCurrencies(FALLBACK_CURRENCIES));
}

function fetchCurrentCurrency() {
    fetch('{{ route('api.currency.current') }}')
        .then(response => response.json())
        .then(data => {
            const symbolEl = document.getElementById('current-currency-symbol');
            const codeEl = document.getElementById('current-currency-code');
            if (symbolEl) symbolEl.textContent = data.symbol;
            if (codeEl) codeEl.textContent = data.code;
        })
        .catch(error => console.error('Error loading current currency:', error));
}

function setCurrency(code) {
    const metaTag = document.querySelector('meta[name="csrf-token"]');
    if (!metaTag) return;

    fetch('{{ route('api.currency.set') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': metaTag.content
        },
        body: JSON.stringify({ code: code })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) window.location.reload();
    })
    .catch(error => console.error('Error setting currency:', error));
}
</script>
