    <!-- 13. Free WordPress Migration -->
    <section class="bg-black py-16 relative z-10 border-y border-gray-800">
        <div class="container max-w-screen-xl mx-auto px-4 flex flex-col md:flex-row items-center gap-12">
            <div class="md:w-1/2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-500 text-xs font-bold uppercase tracking-wider mb-6">
                    <i class="fas fa-exchange-alt"></i> Zero Hassle
                </div>
                <h2 class="text-3xl font-bold mb-4 font-montserrat text-white">Free, Zero-Downtime WordPress Migration</h2>
                <p class="text-gray-400 mb-6 leading-relaxed">Moving your website shouldn't be stressful. Our migration experts handle the entire process for you, ensuring your site remains online and fully functional during the transfer.</p>
                <div class="flex flex-col gap-3 text-sm text-gray-300">
                    <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-[#111] border border-gray-700 flex items-center justify-center font-bold text-white">1</div> Provide your old hosting details</div>
                    <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-[#111] border border-gray-700 flex items-center justify-center font-bold text-white">2</div> Our experts migrate your files & database</div>
                    <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-[#111] border border-gray-700 flex items-center justify-center font-bold text-white">3</div> Review and update DNS seamlessly</div>
                </div>
            </div>
            <div class="md:w-1/2 flex justify-center">
                <div class="relative w-full max-w-md h-64 bg-[#0a0a0a] border border-gray-800 rounded-3xl overflow-hidden flex items-center justify-center">
                    <div class="absolute inset-0 bg-blue-600/5 blur-[50px]"></div>
                    <div class="flex items-center gap-8 relative z-10">
                        <div class="w-20 h-20 bg-[#151515] rounded-2xl border border-gray-700 flex items-center justify-center text-4xl text-gray-500"><i class="fas fa-server"></i></div>
                        <div class="text-blue-500 text-2xl flex items-center">
                            <i class="fas fa-angle-double-right animate-pulse"></i><i class="fas fa-angle-double-right animate-pulse" style="animation-delay: 0.2s"></i>
                        </div>
                        <div class="w-20 h-20 bg-blue-900/30 rounded-2xl border border-blue-500/50 flex items-center justify-center text-4xl text-blue-500 shadow-[0_0_15px_rgba(59,130,246,0.5)]"><i class="fab fa-wordpress"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 14. Target Audience & 15. Use Cases -->
    <section class="bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 font-montserrat text-white">Managed WordPress Hosting for Every Website Type</h2>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">Is Managed WordPress Hosting right for you? Whether you run a simple blog or a high-traffic store, our platform adapts to your needs.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $audiences = [
                        ['title' => 'WooCommerce Stores', 'desc' => 'Faster checkout, secure transactions, and scalable architecture to boost conversions.', 'icon' => 'fa-shopping-cart'],
                        ['title' => 'Business Websites', 'desc' => 'Professional reliability, fast loading times, and rock-solid security for lead generation.', 'icon' => 'fa-briefcase'],
                        ['title' => 'Agencies', 'desc' => 'Manage multiple client sites easily, collaborate with teams, and perform easy maintenance.', 'icon' => 'fa-building'],
                        ['title' => 'Bloggers', 'desc' => 'Better SEO rankings, faster publishing, and hassle-free management so you can focus on writing.', 'icon' => 'fa-pen-nib'],
                        ['title' => 'High-Traffic Sites', 'desc' => 'Resource optimization, Redis caching, and reliability during unexpected traffic spikes.', 'icon' => 'fa-chart-line'],
                        ['title' => 'Membership & LMS', 'desc' => 'Fast performance for logged-in users, smooth student portals, and course dashboards.', 'icon' => 'fa-graduation-cap'],
                        ['title' => 'Portfolio Websites', 'desc' => 'Lightning-fast image loading and high availability to present your work professionally.', 'icon' => 'fa-camera'],
                        ['title' => 'Startup Websites', 'desc' => 'Cost-effective growth, easy scalability, and future-ready infrastructure for rapid expansion.', 'icon' => 'fa-rocket']
                    ];
                @endphp

                @foreach($audiences as $aud)
                <div class="bg-[#151515] border border-gray-800 rounded-2xl p-6 hover:-translate-y-1 hover:border-blue-500/30 transition-all">
                    <div class="w-12 h-12 rounded-full bg-[#1a1a1a] border border-gray-700 flex items-center justify-center text-blue-400 text-lg mb-4">
                        <i class="fas {{ $aud['icon'] }}"></i>
                    </div>
                    <h3 class="font-bold text-white mb-2">{{ $aud['title'] }}</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">{{ $aud['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 16. AI-Powered Management -->
    <section class="bg-black py-20 relative z-10 overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-500/10 border border-purple-500/20 text-purple-400 text-sm font-bold uppercase tracking-wider mb-8 shadow-lg shadow-purple-500/10">
                <i class="fas fa-robot"></i> AI-Powered Management
            </div>
            <h2 class="text-3xl md:text-5xl font-bold mb-6 font-montserrat text-white leading-tight">Build Smarter WordPress Websites with AI</h2>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-10">Leverage built-in AI tools for faster development, content creation, and intelligent site optimization. AI enhances your hosting experience by automating mundane tasks and identifying performance bottlenecks instantly.</p>
            
            <a href="#plansData" class="inline-block bg-purple-600 hover:bg-purple-500 text-white font-semibold py-4 px-10 rounded-xl transition-all shadow-[0_0_20px_rgba(168,85,247,0.3)]">
                Experience AI Hosting
            </a>
        </div>
    </section>

    <!-- 17. Data Centers -->
    <section class="bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="/40 /80 border border-blue-500/20 bg-[#0a0a0a] rounded-3xl p-8 md:p-12 mb-12 flex flex-col md:flex-row items-center gap-8 shadow-2xl">
                <div class="md:w-2/3">
                    <h2 class="text-3xl font-bold mb-4 font-montserrat text-white">Global Data Centers for Faster WordPress</h2>
                    <p class="text-gray-400 text-sm mb-6 leading-relaxed max-w-2xl">Deploy your WordPress site closer to your visitors for maximum speed. Our strategically located data centers offer low-latency routing, high-speed network connectivity, and redundant power infrastructures.</p>
                    <div class="flex flex-wrap gap-4">
                        <span class="bg-black/40 text-blue-400 px-3 py-1 rounded text-xs font-bold border border-blue-500/30">Low-Latency Network</span>
                        <span class="bg-black/40 text-blue-400 px-3 py-1 rounded text-xs font-bold border border-blue-500/30">High Availability</span>
                        <span class="bg-black/40 text-blue-400 px-3 py-1 rounded text-xs font-bold border border-blue-500/30">Redundant Infrastructure</span>
                    </div>
                </div>
                <div class="md:w-1/3 flex justify-center opacity-80">
                    <i class="fas fa-globe-americas text-[10rem] text-blue-500/20"></i>
                </div>
            </div>

            <!-- Support / Contact -->
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-bold mb-4 font-montserrat text-white">Contact Our Team</h2>
                <p class="text-gray-400 text-sm mb-8">Not sure which WordPress plan is right for you? Our experts are here to help you choose, assist with migrations, or provide technical guidance.</p>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="mailto:support@cloudcarehost.com" class="flex items-center gap-2 text-white bg-gray-800 hover:bg-gray-700 px-6 py-3 rounded-full transition-colors border border-gray-700"><i class="fas fa-envelope text-blue-500"></i> support@cloudcarehost.com</a>
                    <button onclick="window.Tawk_API ? Tawk_API.toggle() : false" class="flex items-center gap-2 text-white bg-blue-600 hover:bg-blue-500 px-6 py-3 rounded-full transition-colors font-bold shadow-lg shadow-blue-600/30"><i class="fas fa-comments"></i> 24/7 Live Chat</button>
                </div>
            </div>
        </div>
    </section>

    <!-- 18. Testimonials -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-12 text-center font-montserrat text-white">What Our Customers Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="border border-gray-800 bg-[#0a0a0a] p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-yellow-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"Moving my WooCommerce store to their Managed WordPress plan was the best decision. Load times halved, and sales went up instantly!"</p>
                    <div><h4 class="font-bold text-white text-sm">Sarah Jenkins</h4><span class="text-xs text-gray-600">Store Owner</span></div>
                </div>
                
                <div class="border border-gray-800 bg-[#0a0a0a] p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-yellow-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"The automated backups and malware scanning give me total peace of mind. I haven't worried about my site breaking in months."</p>
                    <div><h4 class="font-bold text-white text-sm">David Chen</h4><span class="text-xs text-gray-600">Blogger</span></div>
                </div>
                
                <div class="border border-gray-800 bg-[#0a0a0a] p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-yellow-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"The free migration was seamless. I provided my old host details, and their experts handled everything with zero downtime."</p>
                    <div><h4 class="font-bold text-white text-sm">Mark T.</h4><span class="text-xs text-gray-600">Agency Director</span></div>
                </div>
                
                <div class="border border-gray-800 bg-[#0a0a0a] p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-yellow-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"Support is incredible. Real WordPress experts who actually know what they are talking about, available 24/7."</p>
                    <div><h4 class="font-bold text-white text-sm">Lisa O.</h4><span class="text-xs text-gray-600">Freelance Developer</span></div>
                </div>

            </div>
        </div>
    </section>

    <!-- 21. FAQ Section -->
    <section class="bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-md mx-auto px-4">
            <h2 class="text-3xl font-bold mb-10 text-center font-montserrat text-white">Frequently Asked Questions</h2>
            <div class="space-y-3">
                @php
                    $faqs = [
                        ['q' => 'What makes Managed WordPress Hosting different from Shared Hosting?', 'a' => 'Managed WordPress hosting is specifically optimized for WordPress. We handle technical tasks like core updates, daily backups, and security optimizations at the server level, whereas shared hosting requires you to manage these manually.'],
                        ['q' => 'Do you provide free WordPress migration?', 'a' => 'Yes! We offer completely free, zero-downtime website migrations. Simply provide your current hosting details, and our experts will safely move your site to CloudCareHost.'],
                        ['q' => 'Is WooCommerce supported?', 'a' => 'Absolutely. Our managed WordPress plans are highly optimized for WooCommerce, offering Redis object caching and high-performance NVMe storage to ensure lightning-fast checkouts.'],
                        ['q' => 'Are plugins and themes updated automatically?', 'a' => 'Yes, our platform can safely automate your WordPress core, theme, and plugin updates to ensure your site is always running the most secure versions.'],
                        ['q' => 'How secure is Managed WordPress Hosting?', 'a' => 'Very secure. We implement a web application firewall (WAF), real-time malware scanning, login protection, and daily automated backups specifically tailored to block WordPress-related threats.']
                    ];
                @endphp

                @foreach($faqs as $faq)
                <div class="/60 border border-gray-800 rounded-lg overflow-hidden bg-[#0a0a0a]">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        {{ $faq['q'] }}
                        <i class="fas fa-chevron-down text-blue-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">{{ $faq['a'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Schema Markup -->
    @push('schema')
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [
        @foreach($faqs as $index => $faq)
        {
          "@type": "Question",
          "name": "{{ $faq['q'] }}",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "{{ $faq['a'] }}"
          }
        }{{ $index < count($faqs) - 1 ? ',' : '' }}
        @endforeach
      ]
    }
    </script>
    @endpush

    <!-- Script for Dynamic Pricing & FAQs -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // FAQ Accordion
            const faqToggles = document.querySelectorAll('.faq-toggle');
            faqToggles.forEach(toggle => {
                toggle.addEventListener('click', () => {
                    const content = toggle.nextElementSibling;
                    const icon = toggle.querySelector('i');
                    
                    document.querySelectorAll('.faq-content').forEach(c => {
                        if (c !== content) c.classList.add('hidden');
                    });
                    document.querySelectorAll('.faq-toggle i').forEach(i => {
                        if (i !== icon) i.style.transform = 'rotate(0deg)';
                    });

                    content.classList.toggle('hidden');
                    icon.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
                });
            });

            // Dynamic Pricing
            const billingBtns = document.querySelectorAll('.billing-btn');
            const planCards = document.querySelectorAll('.pricing-card');

            function updatePrices(period) {
                billingBtns.forEach(btn => {
                    if(btn.dataset.period === period) {
                        btn.classList.remove('text-gray-400', 'hover:text-white');
                        btn.classList.add('bg-blue-600', 'text-white');
                        if(btn.dataset.period === 'annually') {
                            btn.innerHTML = '12 Months <span class="absolute -top-3 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>';
                        }
                    } else {
                        btn.classList.add('text-gray-400', 'hover:text-white');
                        btn.classList.remove('bg-blue-600', 'text-white');
                        if(btn.dataset.period === 'annually') {
                            btn.innerHTML = '12 Months <span class="absolute -top-3 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>';
                        }
                    }
                });

                planCards.forEach(card => {
                    const priceEl = card.querySelector('.plan-price');
                    if (!priceEl) return;
                    
                    const monthlyPrice = parseFloat(priceEl.dataset.monthly);
                    const periodPriceStr = priceEl.dataset[period];
                    
                    if (!periodPriceStr || periodPriceStr === "") return;
                    
                    const periodPrice = parseFloat(periodPriceStr);
                    const curr = priceEl.dataset.curr;
                    const descEl = card.querySelector('.plan-total-desc');
                    const origEl = card.querySelector('.original-price');
                    const discountBadge = card.querySelector('.discount-badge');
                    const discountVal = card.querySelector('.discount-val');
                    
                    let displayPrice = 0;
                    let savings = 0;

                    if(period === 'monthly') {
                        displayPrice = monthlyPrice;
                        descEl.textContent = 'Billed monthly';
                        origEl.classList.add('hidden');
                        discountBadge.classList.add('hidden');
                    } else {
                        let months = 1;
                        if(period === 'quarterly') months = 3;
                        if(period === 'semiannually') months = 6;
                        if(period === 'annually') months = 12;
                        if(period === 'biennially') months = 24;
                        if(period === 'triennially') months = 36;
                        
                        displayPrice = periodPrice / months;
                        const normalTotal = monthlyPrice * months;
                        savings = ((normalTotal - periodPrice) / normalTotal) * 100;
                        
                        descEl.textContent = `Billed ${curr}${periodPrice.toFixed(2)} every ${months} months`;
                        
                        if (savings > 0.01) {
                            origEl.textContent = `${curr}${monthlyPrice.toFixed(2)}`;
                            origEl.classList.remove('hidden');
                            discountVal.textContent = Math.round(savings);
                            discountBadge.classList.remove('hidden');
                        } else {
                            origEl.classList.add('hidden');
                            discountBadge.classList.add('hidden');
                        }
                    }
                    
                    priceEl.textContent = displayPrice.toFixed(2);
                });
            }

            billingBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    updatePrices(btn.dataset.period);
                });
            });

            updatePrices('annually');
        });
    </script>
</x-hosting-layout>
