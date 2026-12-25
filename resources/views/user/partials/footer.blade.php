<footer class="ho-footer block w-full bg-white py-10 lg:py-[60px] xl:py-[100px]">
    <div class="w-full max-w-[1920px] mx-auto px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
        <div class="flex flex-col lg:flex-row lg:justify-between gap-10 lg:gap-16 mb-12">
            {{-- Brand & Payment Column --}}
            <div class="flex flex-col items-start gap-6 lg:max-w-[260px]">
                <a href="{{ url('/') }}" aria-label="EaziHost home">
                    <img loading="lazy" decoding="async" src="{{ asset('images/eazihost-logo.svg') }}"
                        alt="EaziHost" class="h-9 w-auto object-contain" />
                </a>
                <p class="text-sm text-[#555555] leading-[1.75]">
                    Fast, secure web hosting, virtual servers, dedicated infrastructure, and AI-powered tools built to grow with your business.
                </p>
                <ul class="space-y-2 text-sm text-[#434343]">
                    <li class="flex items-center gap-2.5">
                        <i class="fas fa-phone-alt text-[#77a020] w-4 text-xs"></i>
                        <span id="phone" class="cursor-pointer hover:text-[#77a020] transition-colors">+91 8788217891</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fas fa-envelope text-[#77a020] w-4 text-xs"></i>
                        <span id="email" class="cursor-pointer hover:text-[#77a020] transition-colors">support@eazihost.com</span>
                    </li>
                </ul>
                <div class="flex gap-2">
                    <a href="https://www.facebook.com/share/1AztuATB6S/" aria-label="Facebook"
                        class="w-9 h-9 rounded-xl bg-[#f7f7f7] flex items-center justify-center text-[#434343] hover:bg-[#caf355] hover:text-[#262626] transition-colors">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="https://www.instagram.com/cloudcarehost?igsh=bDNxdXEzaWlrMTc1&utm_source=qr" aria-label="Instagram"
                        class="w-9 h-9 rounded-xl bg-[#f7f7f7] flex items-center justify-center text-[#434343] hover:bg-[#caf355] hover:text-[#262626] transition-colors">
                        <i class="fab fa-instagram text-sm"></i>
                    </a>
                    <a href="https://www.linkedin.com/company/cloud-care-host/" aria-label="LinkedIn"
                        class="w-9 h-9 rounded-xl bg-[#f7f7f7] flex items-center justify-center text-[#434343] hover:bg-[#caf355] hover:text-[#262626] transition-colors">
                        <i class="fab fa-linkedin-in text-sm"></i>
                    </a>
                </div>
                <div class="flex flex-wrap gap-3 pt-1 text-[#555555] text-2xl">
                    <i class="fab fa-cc-visa hover:text-[#262626] transition-colors" title="Visa"></i>
                    <i class="fab fa-cc-mastercard hover:text-[#262626] transition-colors" title="Mastercard"></i>
                    <i class="fab fa-cc-amex hover:text-[#262626] transition-colors" title="American Express"></i>
                    <i class="fab fa-cc-paypal hover:text-[#262626] transition-colors" title="PayPal"></i>
                </div>
            </div>

            {{-- 5 Editorial Link Columns matching HostOnce --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:flex lg:justify-between gap-8 lg:gap-10 xl:gap-14 lg:flex-1 lg:flex-wrap">
                <div class="flex flex-col gap-4">
                    <h2 class="font-medium text-sm text-[#262626] leading-[1.74]">Hosting Solutions</h2>
                    <ul class="flex flex-col gap-3 text-sm">
                        <li><a href="{{ route('hosting.shared') }}" class="ho-footer-link">Shared Hosting</a></li>
                        <li><a href="{{ route('hosting.wordpress') }}" class="ho-footer-link">WordPress Hosting</a></li>
                        <li><a href="{{ route('hosting.vps') }}" class="ho-footer-link">VPS Hosting</a></li>
                        <li><a href="{{ route('hosting.dedicated') }}" class="ho-footer-link">Dedicated Server Hosting</a></li>
                        <li><a href="{{ route('hosting.woocommerce') }}" class="ho-footer-link">WooCommerce Hosting</a></li>
                        <li><a href="{{ route('hosting.nodejs') }}" class="ho-footer-link">Node.js Hosting</a></li>
                        <li><a href="{{ route('hosting.reseller') }}" class="ho-footer-link">Reseller Hosting</a></li>
                    </ul>
                </div>

                <div class="flex flex-col gap-4">
                    <h2 class="font-medium text-sm text-[#262626] leading-[1.74]">Domain Solutions</h2>
                    <ul class="flex flex-col gap-3 text-sm">
                        <li><a href="{{ route('domain-name') }}" class="ho-footer-link">Domain Names</a></li>
                        <li><a href="{{ route('ssl') }}" class="ho-footer-link">SSL Certificates</a></li>
                        <li><a href="{{ route('website-migration') }}" class="ho-footer-link">Free Website Migration</a></li>
                    </ul>
                </div>

                <div class="flex flex-col gap-4">
                    <h2 class="font-medium text-sm text-[#262626] leading-[1.74]">Information</h2>
                    <ul class="flex flex-col gap-3 text-sm">
                        <li><a href="{{ route('about-us') }}" class="ho-footer-link">About Us</a></li>
                        <li><a href="{{ route('backups-security') }}" class="ho-footer-link">Backups &amp; Security</a></li>
                        <li><a href="{{ route('development') }}" class="ho-footer-link">Custom Development</a></li>
                        <li><a href="{{ route('hosting.compare') }}" class="ho-footer-link">Compare Hosting</a></li>
                    </ul>
                </div>

                <div class="flex flex-col gap-4">
                    <h2 class="font-medium text-sm text-[#262626] leading-[1.74]">AI Services</h2>
                    <ul class="flex flex-col gap-3 text-sm">
                        <li><a href="{{ route('ai-builder') }}" class="ho-footer-link">AI Website Builder</a></li>
                        <li><a href="{{ route('user.home') }}#ai-server-assistant" class="ho-footer-link">AI Server Assistant</a></li>
                        <li><a href="{{ route('user.home') }}#hosting-options" class="ho-footer-link">Smart Plan Advisor</a></li>
                    </ul>
                </div>

                <div class="flex flex-col gap-4">
                    <h2 class="font-medium text-sm text-[#262626] leading-[1.74]">Help</h2>
                    <ul class="flex flex-col gap-3 text-sm">
                        <li><a href="{{ route('contact') }}" class="ho-footer-link">Contact Us</a></li>
                        <li><a href="{{ route('knowledge-base') }}" class="ho-footer-link">Knowledge Base</a></li>
                        <li><a href="{{ route('blog') }}" class="ho-footer-link">Blog</a></li>
                        <li><a href="https://clients.cloudcarehost.com/login" class="ho-footer-link">Client Area</a></li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Bottom Legal Bar --}}
        <div class="pt-6 border-t border-[rgba(32,32,32,0.08)] flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-[#555555]">
            <div>&copy; {{ date('Y') }} EaziHost. All rights reserved.</div>
            <div class="flex flex-wrap justify-center gap-5 md:gap-7">
                <a href="{{ route('about-us') }}" class="hover:text-[#77a020] transition-colors">About Us</a>
                <a href="{{ route('refund-policy') }}" class="hover:text-[#77a020] transition-colors">Refund Policy</a>
                <a href="{{ route('terms') }}" class="hover:text-[#77a020] transition-colors">Terms of Service</a>
                <a href="{{ route('privacy.policy') }}" class="hover:text-[#77a020] transition-colors">Privacy Policy</a>
                <a href="{{ route('sitemap') }}" class="hover:text-[#77a020] transition-colors">Sitemap</a>
            </div>
        </div>
    </div>

    <script>
        const phoneElement = document.getElementById('phone');
        const emailElement = document.getElementById('email');
        if (phoneElement) {
            phoneElement.addEventListener('click', () => {
                window.location.href = 'tel:+918788217891';
            });
        }
        if (emailElement) {
            emailElement.addEventListener('click', () => {
                window.location.href = 'mailto:support@eazihost.com';
            });
        }
    </script>
</footer>
