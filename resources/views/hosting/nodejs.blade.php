@php 
$startingPrice = null; 
$maxDiscount = 0; 
$currencyPrefix = '$'; 
foreach($data as $plan) { 
    $price = null; 
    $discount = 0; 
    if (isset($plan->usd_triennially) && $plan->usd_triennially > 0) { 
        $price = $plan->usd_triennially / 36; 
        $discount = $plan->usd_discounted_triennially ?? 0; 
    } elseif (isset($plan->usd_biennially) && $plan->usd_biennially > 0) { 
        $price = $plan->usd_biennially / 24; 
        $discount = $plan->usd_discounted_biennially ?? 0; 
    } elseif (isset($plan->usd_annually) && $plan->usd_annually > 0) { 
        $price = $plan->usd_annually / 12; 
        $discount = $plan->usd_discounted_annually ?? 0; 
    } elseif (isset($plan->usd_semiannually) && $plan->usd_semiannually > 0) { 
        $price = $plan->usd_semiannually / 6; 
        $discount = $plan->usd_discounted_semiannually ?? 0; 
    } elseif (isset($plan->usd_quarterly) && $plan->usd_quarterly > 0) { 
        $price = $plan->usd_quarterly / 3; 
        $discount = $plan->usd_discounted_quaterly ?? 0; 
    } elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) { 
        $price = $plan->usd_monthly; 
        $discount = 0; 
    } 
    if ($price !== null && ($startingPrice === null || $price < $startingPrice)) { 
        $startingPrice = $price; 
        $maxDiscount = $discount; 
        $currencyPrefix = $plan->usd_prefix; 
    } 
} 
@endphp

<x-hosting-layout title="High Availability Cloud Provider" description="Step into the online world with hosting optimized for performance and user-friendliness."> @section('title', 'Node.js Hosting | Fast & Scalable App Hosting - cloudcarehost') @section('meta_description', 'Deploy and scale your Node.js apps with SSD storage, high-speed servers, and 24/7 support. Reliable Node.js hosting for developers and businesses.') @section('meta_keywords', 'node.js hosting, node.js server hosting, scalable node hosting, deploy node apps, fast node.js hosting, affordable node.js hosting') @section('meta_author', 'cloudcarehost') <div class="mb-12"> <!-- Hero Section --> <section class="bg-white relative overflow-hidden py-18" > <div class="absolute inset-0" style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.08) 0%, transparent 70%);"></div> <div class="container max-w-screen-xl mx-auto mx-auto mx-auto px-4 flex flex-col lg:flex-row lg:space-x-4 items-center relative z-10"> <div class="lg:w-1/2 mb-12 lg:mb-0 text-center lg:text-left animate__animated animate__fadeInDown"> <h1 class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"><span class="w-2 h-2 bg-primary rounded-full shrink-0"></span> Fast &amp; Scalable Node.js Hosting</h1> <h2 class="text-3xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight"> Blazing Fast & Developer-Friendly</h2> <h2 class="text-gray-900">Up to 75% Off on the Fastest Node.js Hosting</h2> <p class="text-lg text-gray-600 mb-8 animate__animated animate__fadeInDown animate__delay-1s"> Experience lightning-fast performance, seamless app deployment, and expert support built for JavaScript developers worldwide. Perfect for production apps, testing environments, or high-traffic projects. </p> <!-- <div class="max-w-lg mx-auto lg:mx-0 mb-6 animate__animated animate__fadeInUp animate__delay-1s"> <form class="flex flex-col sm:flex-row gap-0 sm:gap-0 shadow-xl rounded-lg overflow-hidden"> <input type="text" placeholder="Find your perfect domain name..." class="flex-grow px-5 py-4 focus:outline-none text-gray-700"> <button type="submit" class="bg-primary-hover hover:bg-orange-700 text-gray-900 px-6 py-4 font-medium transition-colors">Search</button> </form> </div> --> <div class="flex flex-wrap justify-center mb-8 lg:justify-start gap-3 animate__animated animate__fadeIn animate__delay-2s"> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700" > Instant Node.js App Deployment</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700" > Latest Versions: 16.x, 18.x, 20.x, 22.x, 24.x</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700" >Git Integration for Seamless Deployments</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700" >Full Terminal & SSH Access</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700" >Expert Node.js Support 24×7</span> <!-- <span class="bg-white px-4 py-2 rounded-full text-sm font-medium shadow-sm">cPanel + WHM</span> --> </div> @php $startingPrice = null; $maxDiscount = 0; $currencyPrefix = '$'; foreach($data as $plan) { $price = null; $discount = 0; if (isset($plan->usd_triennially) && $plan->usd_triennially > 0) { $price = $plan->usd_triennially / 36; $discount = $plan->usd_discounted_triennially ?? 0; } elseif (isset($plan->usd_biennially) && $plan->usd_biennially > 0) { $price = $plan->usd_biennially / 24; $discount = $plan->usd_discounted_biennially ?? 0; } elseif (isset($plan->usd_annually) && $plan->usd_annually > 0) { $price = $plan->usd_annually / 12; $discount = $plan->usd_discounted_annually ?? 0; } elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) { $price = $plan->usd_monthly; $discount = 0; } if ($price !== null && ($startingPrice === null || $price < $startingPrice)) { $startingPrice = $price; $maxDiscount = $discount; $currencyPrefix = $plan->usd_prefix; } } @endphp @if($startingPrice !== null) <div class="mb-6 text-left"> <span class="text-xs text-neutral-400 block uppercase tracking-wider mb-1 font-semibold">Starting at</span> <div class="flex items-baseline gap-2 flex-wrap"> <span class="text-3xl font-extrabold text-gray-900 font-poppins"> {!! $currencyPrefix !!}{{ number_format($startingPrice, 2) }}<span class="text-sm font-normal text-neutral-400">/mo*</span> </span> @if($maxDiscount > 0) <span class="bg-primary/10 text-primary text-xs font-semibold px-2.5 py-1 rounded-full border border-gray-200 border-primary/20"> Save {{ $maxDiscount }}% </span> @endif </div> </div> @endif <a href="#plansData" class="btn-accent text-white block w-47 text-gray-900 text-center py-2 px-4 rounded-lg font-medium transition-colors"> View Hosting Plans </a> </div> <div class="lg:w-1/2 animate__animated animate__fadeInRight animate__delay-1s"> <x-vector-illustration name="nodejs-hosting" alt="Cloud Hosting Illustration" class="max-w-full animate-float" /> </div> </div> </section> <!-- Billing Toggle --> <section class="py-10 lg:py-20" style="background-color:#f3f6fa;"> <div id="plansData" class="container max-w-screen-xl mx-auto px-4"> <h2 class="text-3xl md:text-4xl font-bold font-poppins text-center mb-4 text-gray-900">Host Your Node.js Apps Without Limits</h2> <p class="text-gray-600 text-lg text-center max-w-2xl mx-auto mb-8"> Experience lightning-fast performance, full control, and rock-solid reliability. cloudcarehost gives developers the freedom and support to focus on building, not troubleshooting. </p> <div id="plans" class="flex justify-center mb-8"> <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full"> @include('components.billing-cycle-buttons') </div> </div> <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"> @foreach($data as $plan)
<div class="plan-card flex flex-col relative h-full bg-white rounded-2xl p-6 shadow-md hover:shadow-xl border border-gray-100" data-plan="{{ $plan->slug2 ?? '' }}" style="background-color: #ffffff !important;">
    @if(!empty($plan->is_featured) && !empty($plan->badge_text))
    <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center"><span class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg shadow-sky-500/30">{{ $plan->badge_text }}</span></div>
    @endif
    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan->name }}</h3>
    <div class="plan-price-row">
        <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span><span class="plan-price-suffix">/mo</span>
    </div>
    <div class="discount-badge hidden">Save <span class="discount-percent">{{ (int) round($plan->usd_discounted_annually ?? 0) }}</span>%</div>
    <p class="plan-total" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
    <div class="original-price" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
    <ul class="text-left space-y-4 mb-8 flex-1">
        @php
            $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
        @endphp
        @if(is_array($features))
            @foreach($features as $feature)
            <li><i class="fas fa-check text-green-500 mr-2"></i> {{ $feature }}</li>
            @endforeach
        @endif
    </ul>

    <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="w-full clay-btn py-4 text-white">
        Select Plan
    </a>
</div>
@endforeach </div> </div> </section> <script> document.addEventListener('DOMContentLoaded', function () { const billingButtons = document.querySelectorAll('.billing-btn'); const defaultPeriod = billingButtons[0]?.dataset.period; // Function to safely get element or return null function safeQuerySelector(selector, parent = document) { try { return parent.querySelector(selector); } catch (e) { console.error('Error selecting element:', e); return null; } } // Function to update all plan prices function updatePrices(period) { // Update button styles billingButtons.forEach(btn => { if (btn && btn.dataset.period === period) { btn.classList.remove('bg-transparent', 'text-gray-600', 'bg-primary-hover', 'bg-primary', 'text-white'); btn.classList.add('bg-primary-hover', 'text-white'); } else if (btn) { btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white'); btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white'); btn.classList.add('bg-transparent', 'text-gray-600'); } }); // Update plan prices - safely handle cases where elements might not exist const planCards = document.querySelectorAll('.plan-card'); planCards.forEach(card => { if (!card) return; const priceElement = safeQuerySelector('.plan-price', card); const totalElement = safeQuerySelector('.plan-total', card); const originalPriceElement = safeQuerySelector('.original-price', card); const discountBadge = safeQuerySelector('.discount-badge', card); // Check if all required elements exist if (!priceElement || !totalElement || !originalPriceElement || !discountBadge) { console.warn('Missing pricing elements in plan card'); return; } // Get the price data from data attributes const curr = priceElement.dataset.curr; const monthlyPrice = parseFloat(priceElement.dataset.monthly); const periodPrice = parseFloat(priceElement.dataset[period]); console.log("Hitesh", curr); // Validate prices if (isNaN(monthlyPrice) || isNaN(periodPrice)) { console.error('Invalid price data for period:', period); return; } // Calculate the equivalent monthly price for display const activeButton = Array.from(billingButtons).find(button => button.dataset.period === period); const months = Number(activeButton?.dataset.months) || 1; const equivalentMonthlyPrice = (periodPrice / months).toFixed(2); // Update the displayed price priceElement.textContent = `${curr}${equivalentMonthlyPrice}`; // Update the billing description if (totalElement.dataset[period]) { totalElement.textContent = totalElement.dataset[period]; } // Update the original price if applicable if (originalPriceElement.dataset[period]) { originalPriceElement.textContent = originalPriceElement.dataset[period]; } else { originalPriceElement.textContent = ''; } // Show/hide discount badge for non-monthly periods if (period === 'monthly') { discountBadge.classList.add('hidden'); } else { // Calculate the actual discount percentage const fullPrice = monthlyPrice * months; const discountPercent = Math.round((1 - (periodPrice / fullPrice)) * 100); const discountPercentElement = safeQuerySelector('.discount-percent', discountBadge); if (discountPercentElement) { discountPercentElement.textContent = discountPercent; } if (discountPercent > 0) { discountBadge.classList.remove('hidden'); } else { discountBadge.classList.add('hidden'); } } }); } 
        // Set up click events for billing period buttons billingButtons.forEach(button => { if (button) { button.addEventListener('click', function () { const period = this.dataset.period; updatePrices(period); }); } }); // Initialize with default period only if we have billing buttons if (defaultPeriod) { updatePrices(defaultPeriod); } }); // Handle currency API errors gracefully if (typeof loadCurrencies === 'function') { // Wrap the currency loading in a try-catch try { loadCurrencies(); } catch (e) { console.error('Error loading currencies:', e); // You might want to hide currency switcher or show a message const currencySwitcher = document.querySelector('.currency-switcher'); if (currencySwitcher) { currencySwitcher.style.display = 'none'; } } } </script> <style> .discount-badge.hidden { display: none !important; } </style> <!-- Section 1: Hero/Intro Section --> <section class="bg-white py-16" > <div class="absolute inset-0" style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.06) 0%, transparent 70%);"></div> <div class="container mx-auto px-4 max-w-6xl relative z-10"> <div class="flex flex-col md:flex-row items-center"> <div class="md:w-1/2 mb-10 md:mb-0"> <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight text-gray-900">Deploy Your Node.js App Effortlessly</h1> <p class="text-lg md:text-xl mb-8 text-gray-600">cloudcarehost makes Node.js hosting simple and powerful. Upload your app or connect from Git, install dependencies in a few clicks, and get your project live instantly. Enjoy blazing-fast performance, full control, and built-in tools like PM2, SSL, and caching, all designed so you can focus on building, not configuring.</p> <!-- <button class="bg-primary hover:bg-primary text-gray-900 font-bold py-3 px-8 rounded-lg transition duration-300 transform hover:scale-105">Get Started Now</button> --> </div> <div class="md:w-1/2 flex justify-center"> <div class="rounded-xl p-8 w-full max-w-md" > <div class="rounded-lg p-6 mb-4" > <div class="flex items-center mb-4"> <div class="w-3 h-3 rounded-full bg-primary mr-2"></div> <div class="w-3 h-3 rounded-full bg-primary mr-2"></div> <div class="w-3 h-3 rounded-full bg-primary"></div> </div> <div class="bg-white rounded p-4 font-mono text-sm text-primary"> <p>$ npm start</p> <p class="">Server running on port 3000</p> <p class="text-gray-500">> Your app is live!</p> </div> </div> </div> </div> </div> </div> </section>
<!-- Section 2: Features Section -->
<section class="bg-gray-50 py-10 lg:py-24 border-y border-gray-200/80 relative overflow-hidden z-10">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-primary/5 via-transparent to-transparent pointer-events-none"></div>
    <div class="container mx-auto px-4 max-w-screen-xl relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary font-bold text-xs uppercase tracking-wider mb-4 border border-gray-200 border-primary/20">
                JavaScript Optimized
            </span>
            <h2 class="text-3xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight">
                Developer-Friendly <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-blue-600">Hosting Environment</span>
            </h2>
            <p class="text-lg text-gray-600 leading-relaxed">
                Everything you need to write, host, and scale Node.js applications with zero friction.
            </p>
        </div>
    </section>

    {{-- 5. WHY CHOOSE NODE.JS HOSTING --}}
    <section class="section-spacing bg-slate-50 border-t border-slate-200">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900 mb-6 tracking-tight">Why Choose Node.js Hosting?</h2>
                <p class="text-lg text-slate-600 font-medium">
                    Node.js gives developers the flexibility to build everything from lightweight APIs to data-driven platforms and real-time applications.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[minmax(180px,auto)]">
                @foreach([
                    ['Run Node.js Applications in a Production Environment', 'fa-server', 'sky', 'Move Node.js projects beyond local development and run them in a hosting environment built for live applications. Get the server environment needed to keep websites, APIs, and backend services accessible to users.', 'md:col-span-2 md:row-span-2'],
                    ['Choose the Node.js Version Your Application Needs', 'fa-code-branch', 'emerald', 'Different applications can depend on different Node.js releases. Version flexibility helps developers select the runtime their project requires and maintain compatibility with its frameworks, packages, and dependencies.', 'md:col-span-1 md:row-span-2'],
                    ['Deploy npm-Based Applications Easily', 'fa-box-open', 'indigo', 'Node.js projects often rely on npm packages for essential functionality. A suitable hosting environment makes it easier to install dependencies, manage packages, and get npm-based applications ready for deployment.', 'md:col-span-1 md:row-span-2'],
                    ['Host APIs and Backend Applications', 'fa-network-wired', 'rose', 'Node.js is well suited to backend development, from REST APIs and authentication services to application logic and database-driven systems.', 'md:col-span-1 md:row-span-1'],
                    ['Support Real-Time Applications', 'fa-bolt', 'amber', 'Applications that depend on live communication need more than traditional request-and-response hosting. Node.js works well for real-time experiences such as chat platforms, notifications, collaboration tools, and live dashboards.', 'md:col-span-1 md:row-span-2'],
                    ['Scale as Your Application Grows', 'fa-arrow-up', 'sky', 'As an application attracts more users and handles more requests, its hosting needs can change.', 'md:col-span-2 md:row-span-1']
                ] as $item)
                <div class="organic-panel {{ $item[4] }} p-8 text-left group border border-slate-200 bg-white hover:bg-{{ $item[2] }}-50 transition-colors duration-300 flex flex-col justify-between overflow-hidden relative">
                    <div class="absolute -right-6 -top-6 text-{{ $item[2] }}-100 opacity-50 group-hover:opacity-100 transition-opacity">
                        <i class="fas {{ $item[1] }} text-9xl"></i>
                    </div>
                    <div class="w-14 h-14 bg-{{ $item[2] }}-100 rounded-xl flex items-center justify-center text-{{ $item[2] }}-500 text-xl mb-6 shadow-sm relative z-10 group-hover:scale-110 transition-transform">
                        <i class="fas {{ $item[1] }}"></i>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-xl font-bold text-slate-900 mb-3">{{ $item[0] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed font-medium">{{ $item[3] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. EVERYTHING YOU NEED --}}
    <section class="section-spacing relative bg-slate-50 border-y border-slate-200 overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCI+PGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiM2NDc0OGIwNSIvPjwvc3ZnPg==')] bg-center opacity-80"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <h2 class="text-3xl lg:text-5xl font-extrabold text-center text-slate-900 mb-6 drop-shadow-sm">Everything You Need for Node.js Hosting</h2>
            <p class="text-center text-slate-600 text-lg max-w-3xl mx-auto mb-16 font-medium">
                From choosing the right runtime to managing application dependencies, cloudcarehost provides the essentials needed to deploy and manage Node.js applications with less friction.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['Multiple Node.js Versions', 'fa-code-branch', 'Choose the Node.js version your application requires for better compatibility with its frameworks, packages, and existing code.'],
                    ['npm & Package Management', 'fa-box', 'Install and manage the npm packages your application depends on, making it easier to set up projects and keep their dependencies organized.'],
                    ['High-Performance NVMe Storage', 'fa-hdd', 'NVMe storage helps applications access files and data quickly, creating a responsive foundation for Node.js projects and their supporting workloads.'],
                    ['Powerful CPU & RAM Resources', 'fa-microchip', 'Get the processing power and memory your application needs to handle its workloads smoothly, whether it is serving web requests, running APIs, or processing application logic.'],
                    ['SSL Certificate Included', 'fa-lock', 'Protect data exchanged between your application and its visitors with an included SSL certificate, while giving users a secure browsing experience.'],
                    ['Application & Process Management', 'fa-tasks', 'Manage your Node.js applications and their running processes from a practical hosting environment, making everyday administration easier.'],
                    ['Database Support', 'fa-database', 'Connect your Node.js applications with the databases they need to store, retrieve, and manage application data.'],
                    ['Developer-Friendly Environment', 'fa-laptop-code', 'Work in an environment designed around the needs of modern developers, with the tools and flexibility required to deploy and manage Node.js projects.'],
                    ['24/7 Expert Support', 'fa-headset', 'Get assistance whenever hosting-related questions or technical issues arise, so development does not have to stop when something needs attention.']
                ] as $item)
                <div class="bg-white border border-slate-200 p-6 rounded-2xl hover:bg-slate-50 transition-all duration-300 shadow-sm group">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-indigo-50 border border-indigo-100 rounded-full flex items-center justify-center text-indigo-500 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition-colors">
                            <i class="fas {{ $item[1] }} text-xl"></i>
                        </div>
                        <h5 class="text-lg font-bold text-slate-900 leading-tight">{{ $item[0] }}</h5>
                    </div>
                    <p class="text-sm text-slate-600 font-medium">{{ $item[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. PERFORMANCE & RESOURCES --}}
    <section class="section-spacing bg-white border-t border-slate-100 relative overflow-hidden">
        <div class="absolute inset-0 bg-slate-50 [mask-image:linear-gradient(to_bottom,transparent,black,transparent)] opacity-50"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6">Built for Fast Node.js Application Performance</h2>
                <p class="text-lg text-slate-600 mb-8 leading-relaxed font-medium">
                    A Node.js application needs more than a compatible runtime. cloudcarehost combines performance-focused resources to give applications a solid foundation for everyday workloads.
                </p>
            </div>
            
            <div class="space-y-12">
                @foreach([
                    ['High-Speed NVMe Storage', 'Fast NVMe storage reduces the time applications spend accessing files and data, helping create a more responsive hosting environment.', 'fa-bolt'],
                    ['Optimized Server Infrastructure', 'Run applications on infrastructure configured to deliver consistent performance for modern Node.js workloads.', 'fa-server'],
                    ['Dedicated CPU & RAM Resources', 'More predictable access to CPU and memory gives applications the resources they need to handle processing demands without relying solely on shared capacity.', 'fa-microchip'],
                    ['Low-Latency Network Connectivity', 'Efficient network connectivity helps requests travel between applications and users with less delay, which matters for APIs, interactive applications, and real-time experiences.', 'fa-network-wired'],
                    ['Reliable Server Uptime', 'Keep applications available for customers and users with infrastructure built around dependable server operation and consistent availability.', 'fa-shield-alt']
                ] as $index => $item)
                <div class="flex flex-col md:flex-row items-center gap-8 {{ $index % 2 == 1 ? 'md:flex-row-reverse' : '' }}">
                    <div class="w-full md:w-1/2 flex {{ $index % 2 == 1 ? 'justify-start' : 'justify-end' }}">
                        <div class="w-24 h-24 bg-white shadow-xl rounded-3xl flex items-center justify-center text-4xl text-sky-500 border border-slate-100 rotate-3 hover:rotate-0 transition-transform">
                            <i class="fas {{ $item[2] }}"></i>
                        </div>
                    </div>
                    <div class="w-full md:w-1/2 text-center md:text-left bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-lg transition-shadow relative overflow-hidden">
                        <div class="text-sky-500 font-black text-6xl opacity-10 absolute -mt-4 -ml-4">{{ $index + 1 }}</div>
                        <h4 class="text-xl font-bold text-slate-900 mb-3 relative z-10">{{ $item[0] }}</h4>
                        <p class="text-slate-600 relative z-10 font-medium">{{ $item[1] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. DEVELOPER ENVIRONMENT --}}
    <section class="section-spacing bg-white border-y border-slate-100 font-sans">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 tracking-tight">A Node.js Environment Built for Developers</h2>
                <p class="text-lg text-slate-600">
                    A good Node.js hosting environment should make deployment feel straightforward, not like a server administration project. cloudcarehost provides the core environment developers need.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 font-mono">
                @foreach([
                    ['Node.js Runtime', 'Run applications using the Node.js runtime version required by the project, helping maintain compatibility with the application\'s code and dependencies.'],
                    ['npm Package Management', 'Use npm to install, update, and manage the packages your application relies on.'],
                    ['Environment Variables', 'Configure application settings such as API keys, database credentials, and other environment-specific values without hard-coding them into the application.'],
                    ['SSH Access', 'Access the hosting environment through SSH when available, giving developers a convenient way to perform command-line tasks and manage their applications.'],
                    ['Git & Deployment', 'Connect a Git-based workflow when supported to make application updates and deployments more organized and developer-friendly.'],
                    ['Application Startup', 'Define the command your Node.js application uses to start, making it easier to get the project running after deployment or a restart.'],
                    ['Process Management', 'Manage running application processes so Node.js services can remain active and easier to maintain.'],
                    ['Port Configuration', 'Configure the application environment around the port used by the Node.js application, helping requests reach the correct service.'],
                    ['Database Connection', 'Connect applications to their required database and provide the backend data access needed for dynamic websites, APIs, and web applications.'],
                    ['Logs & Troubleshooting', 'Review application and server logs to identify errors, investigate unexpected behavior, and troubleshoot issues more efficiently.']
                ] as $item)
                <div class="bg-slate-50 rounded-lg border border-slate-200 overflow-hidden shadow-sm hover:border-sky-400 transition-colors">
                    <div class="bg-slate-100 px-4 py-2 flex items-center gap-2 border-b border-slate-200">
                        <div class="w-3 h-3 rounded-full bg-rose-400"></div>
                        <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                        <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                        <span class="text-xs text-slate-400 ml-2">~ /dev/env</span>
                    </div>
                    <div class="p-5">
                        <h5 class="text-sky-600 font-bold mb-3 flex items-center gap-2 font-sans"><i class="fas fa-terminal text-xs"></i> {{ $item[0] }}</h5>
                        <p class="text-sm text-slate-600 leading-relaxed">$ {{ $item[1] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. HOW TO DEPLOY --}}
    <section class="section-spacing bg-white border-b border-slate-200">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 text-center">How to Deploy a Node.js Application</h2>
            <p class="text-center text-slate-600 max-w-3xl mx-auto mb-16">
                Deploying a Node.js application involves preparing the hosting environment, uploading the project, installing its dependencies, and configuring how the application should run.
            </p>
            
            <div class="relative max-w-4xl mx-auto">
                <div class="absolute left-8 md:left-1/2 top-0 bottom-0 w-1 bg-sky-100 -translate-x-1/2"></div>
                <div class="space-y-12">
                    @foreach([
                        ['1. Choose a Plan', 'Select a plan with enough CPU, RAM, storage, and other resources for the application\'s current workload.'],
                        ['2. Upload or Connect', 'Upload the Node.js project to the hosting account or connect it through an available Git-based deployment method.'],
                        ['3. Select Node.js Version', 'Choose the Node.js runtime version that matches the application\'s requirements and dependencies.'],
                        ['4. Install npm Dependencies', 'Install the packages listed in the project\'s package.json file so the application has everything it needs to run.'],
                        ['5. Environment Variables', 'Add required configuration values such as database credentials, API keys, application settings, and other environment-specific variables.'],
                        ['6. Startup Command', 'Specify the command used to start the application, such as the project\'s configured npm start script.'],
                        ['7. Connect Domain', 'Point the desired domain or subdomain to the Node.js application so visitors can access it through a familiar web address.'],
                        ['8. Test & Launch', 'Check the application, review the logs if needed, and verify that pages, APIs, database connections, and other essential functions work as expected before going live.']
                    ] as $index => $item)
                    <div class="relative flex flex-col md:flex-row items-center {{ $index % 2 == 0 ? 'md:flex-row-reverse' : '' }}">
                        <div class="w-full md:w-1/2 {{ $index % 2 == 0 ? 'md:pl-12' : 'md:pr-12 text-right' }} mb-4 md:mb-0 pl-16 md:pl-0">
                            <div class="bg-slate-50 p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-sky-300 transition-colors">
                                <h4 class="font-bold text-slate-900 mb-2">{{ $item[0] }}</h4>
                                <p class="text-sm text-slate-600 font-medium">{{ $item[1] }}</p>
                            </div>
                        </div>
                        <div class="absolute left-8 md:left-1/2 w-8 h-8 rounded-full bg-sky-500 border-4 border-white shadow flex items-center justify-center -translate-x-1/2 text-white font-bold text-xs">
                            <i class="fas fa-check"></i>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 10. WHAT CAN YOU HOST --}}
    <section class="section-spacing bg-white border-t border-slate-100 relative">
        <div class="absolute top-0 right-0 w-96 h-96 bg-purple-100 rounded-full blur-3xl opacity-50 -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-sky-100 rounded-full blur-3xl opacity-50 translate-y-1/2 -translate-x-1/2"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 tracking-tight">What Can You Host With Node.js Hosting?</h2>
                <p class="text-lg text-slate-600 font-medium">
                    Node.js is more than a runtime for building websites. Its event-driven architecture makes it a practical choice for applications that need responsive backends, API connectivity, live interactions, or frequent data exchange.
                </p>
            </div>
            
            <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">
                @foreach([
                    ['Node.js Web Applications', 'Build and host dynamic web applications that use JavaScript on both the frontend and backend. Node.js can handle application logic, user requests, database interactions, and other server-side tasks.'],
                    ['REST APIs', 'Create and host REST APIs that connect websites, mobile apps, dashboards, and other services. Node.js provides a flexible backend for applications that need to exchange data through API endpoints.'],
                    ['Express.js Applications', 'Run applications built with Express.js, one of the most widely used frameworks in the Node.js ecosystem. It provides a lightweight foundation for websites, APIs, and backend services.'],
                    ['Real-Time Applications', 'Power applications where information needs to move between users and the server with minimal delay. Node.js is well suited to chat applications, live notifications, collaborative tools, and real-time dashboards.'],
                    ['SaaS Applications', 'Host the backend infrastructure behind subscription-based software products. Node.js can handle APIs, authentication, business logic, database communication, and other services that SaaS platforms depend on.'],
                    ['Backend Applications', 'Run server-side applications responsible for authentication, data processing, business logic, integrations, and communication with databases or third-party services.'],
                    ['Business Dashboards', 'Build interactive dashboards that bring business data into one place. Node.js can power the backend services that collect, process, and deliver information to dashboard interfaces.'],
                    ['E-Commerce Backends', 'Support the backend operations behind modern online stores, including APIs, product data, customer accounts, authentication, and connections between different services.'],
                    ['Microservices', 'Deploy individual Node.js services that perform specific functions within a larger application architecture. This approach can make complex applications easier to develop, update, and maintain.']
                ] as $index => $item)
                <div class="bg-white p-6 rounded-2xl border border-slate-200 hover:border-sky-400 hover:shadow-lg transition-all duration-300 break-inside-avoid shadow-sm group">
                    <h5 class="text-lg font-bold text-slate-900 mb-3 group-hover:text-sky-600 transition-colors"><i class="fas fa-layer-group text-sky-400 mr-2 opacity-70"></i>{{ $item[0] }}</h5>
                    <p class="text-sm text-slate-600 leading-relaxed font-medium">{{ $item[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 11. WHO SHOULD USE NODE.JS HOSTING --}}
    <section class="section-spacing relative bg-slate-50 text-slate-900 overflow-hidden">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full max-w-5xl bg-gradient-to-r from-sky-500/10 via-purple-500/10 to-pink-500/10 blur-3xl rounded-full"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl lg:text-4xl font-extrabold mb-6 text-slate-900">Who Should Use Node.js Hosting?</h2>
                <p class="text-slate-600 font-medium text-lg">
                    Node.js hosting is a strong fit for anyone building applications that rely on server-side JavaScript, APIs, dynamic functionality, or real-time communication.
                </p>
            </div>
            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50">
                            <th class="p-6 font-bold text-slate-900 text-lg uppercase tracking-wider">User</th>
                            <th class="p-6 font-bold text-slate-900 text-lg uppercase tracking-wider">Why Node.js Hosting?</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach([
                            ['Developers', 'Deploy and manage JavaScript-based applications in a production environment.'],
                            ['Startups', 'Launch new applications with an environment that can grow alongside the project.'],
                            ['SaaS Businesses', 'Run APIs, backend services, and application logic behind software products.'],
                            ['Agencies', 'Host and manage Node.js applications developed for multiple clients and projects.'],
                            ['E-commerce Businesses', 'Support dynamic backend systems, APIs, integrations, and customer-facing functionality.'],
                            ['Businesses', 'Run custom web applications built around specific operational or customer needs.']
                        ] as $item)
                        <tr class="hover:bg-slate-50 transition-colors duration-200 group">
                            <td class="p-6 font-bold text-slate-900 text-lg group-hover:text-sky-600 transition-colors">{{ $item[0] }}</td>
                            <td class="p-6 text-slate-600 font-medium">{{ $item[1] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- 12. NODE.JS HOSTING VS OTHERS --}}
    <section class="section-spacing bg-white border-b border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-extrabold text-slate-900 mb-6 text-center tracking-tight">Node.js Hosting vs Traditional Web Hosting</h2>
            <p class="text-center text-slate-600 max-w-3xl mx-auto mb-12 font-medium">Node.js hosting provides an environment configured to run applications using the Node.js runtime, while traditional web hosting is often designed around common website technologies such as PHP.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-0 border border-slate-200 rounded-3xl overflow-hidden shadow-sm max-w-5xl mx-auto mb-20">
                <div class="bg-sky-50 p-8 md:p-12 border-b md:border-b-0 md:border-r border-slate-200 relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 text-sky-100 opacity-50"><i class="fab fa-node-js text-9xl"></i></div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-6 relative z-10 flex items-center gap-3"><i class="fas fa-check-circle text-sky-500"></i> Node.js Hosting</h3>
                    <ul class="space-y-5 relative z-10">
                        <li><strong class="block text-slate-900 mb-1">Runtime</strong><span class="text-slate-600">Built to support the Node.js runtime</span></li>
                        <li><strong class="block text-slate-900 mb-1">Best Suited For</strong><span class="text-slate-600">Node.js websites, APIs, backend services</span></li>
                        <li><strong class="block text-slate-900 mb-1">Package Management</strong><span class="text-slate-600">Supports npm dependencies natively</span></li>
                        <li><strong class="block text-slate-900 mb-1">Application Management</strong><span class="text-slate-600">Includes environment for Node.js apps</span></li>
                    </ul>
                </div>
                <div class="bg-white p-8 md:p-12 relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 text-slate-50 opacity-50"><i class="fas fa-server text-9xl"></i></div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-6 relative z-10 flex items-center gap-3"><i class="fas fa-server text-slate-400"></i> Traditional Hosting</h3>
                    <ul class="space-y-5 relative z-10">
                        <li><strong class="block text-slate-900 mb-1">Runtime</strong><span class="text-slate-600">Configured primarily for technologies like PHP</span></li>
                        <li><strong class="block text-slate-900 mb-1">Best Suited For</strong><span class="text-slate-600">Websites supported by the hosting environment</span></li>
                        <li><strong class="block text-slate-900 mb-1">Package Management</strong><span class="text-slate-600">Depends on supported technology stack</span></li>
                        <li><strong class="block text-slate-900 mb-1">Application Management</strong><span class="text-slate-600">Focused on website, files, databases</span></li>
                    </ul>
                </div>
            </div>

            <h2 class="text-3xl font-extrabold text-slate-900 mb-6 text-center tracking-tight">Node.js Hosting vs VPS Hosting</h2>
            <p class="text-center text-slate-600 max-w-4xl mx-auto mb-12 font-medium">
                Node.js hosting and VPS hosting describe different aspects of hosting. Node.js hosting refers to an environment that supports Node.js applications, while VPS hosting provides a virtual server with greater control.
            </p>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                <div class="bg-gradient-to-br from-sky-500 to-indigo-600 p-1 rounded-2xl shadow-lg hover:-translate-y-1 transition-transform">
                    <div class="bg-white h-full p-8 rounded-xl">
                        <h3 class="text-xl font-bold text-sky-600 mb-6 flex items-center gap-2"><i class="fas fa-bolt"></i> Node.js Hosting</h3>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3"><i class="fas fa-check text-sky-500 mt-1 bg-sky-50 p-1 rounded-full text-xs"></i><span class="text-slate-700 font-medium">You need an environment that supports Node.js natively.</span></li>
                            <li class="flex items-start gap-3"><i class="fas fa-check text-sky-500 mt-1 bg-sky-50 p-1 rounded-full text-xs"></i><span class="text-slate-700 font-medium">You prefer a simpler hosting setup with less server administration.</span></li>
                            <li class="flex items-start gap-3"><i class="fas fa-check text-sky-500 mt-1 bg-sky-50 p-1 rounded-full text-xs"></i><span class="text-slate-700 font-medium">Focus on deploying apps rather than configuring servers.</span></li>
                            <li class="flex items-start gap-3"><i class="fas fa-check text-sky-500 mt-1 bg-sky-50 p-1 rounded-full text-xs"></i><span class="text-slate-700 font-medium">Your application's resource requirements fit the hosting plan.</span></li>
                        </ul>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-slate-200 to-slate-300 p-1 rounded-2xl shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="bg-slate-50 h-full p-8 rounded-xl text-slate-900">
                        <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2"><i class="fas fa-terminal text-slate-400"></i> VPS Hosting</h3>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3"><i class="fas fa-check text-emerald-500 mt-1 bg-emerald-50 p-1 rounded-full text-xs"></i><span class="text-slate-700 font-medium">You need root or administrator-level access to the server.</span></li>
                            <li class="flex items-start gap-3"><i class="fas fa-check text-emerald-500 mt-1 bg-emerald-50 p-1 rounded-full text-xs"></i><span class="text-slate-700 font-medium">Application requires custom OS configurations.</span></li>
                            <li class="flex items-start gap-3"><i class="fas fa-check text-emerald-500 mt-1 bg-emerald-50 p-1 rounded-full text-xs"></i><span class="text-slate-700 font-medium">Need control over installed software, networking, or security.</span></li>
                            <li class="flex items-start gap-3"><i class="fas fa-check text-emerald-500 mt-1 bg-emerald-50 p-1 rounded-full text-xs"></i><span class="text-slate-700 font-medium">You have the technical knowledge to manage a VPS.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <p class="text-center font-bold text-slate-800 max-w-4xl mx-auto py-5 px-6 bg-slate-50 border border-slate-200 shadow-sm rounded-xl">
                <span class="text-sky-600 uppercase tracking-widest text-xs block mb-2">The Verdict</span>
                Choose Node.js hosting when you want a Node.js-ready environment with simpler management. Choose a VPS when you need deeper server-level control and customization.
            </p>
        </div>
    </section>

    {{-- 13. SECURITY --}}
    <section class="section-spacing bg-white border-y border-slate-100 text-slate-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCI+CjxjaXJjbGUgY3g9IjIiIGN5PSIyIiByPSIyIiBmaWxsPSJyZ2JhKDAsMCwwLDAuMDMpIiAvPjwvc3ZnPg==')] opacity-50"></div>
        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-emerald-100/50 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="inline-block px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-600 font-bold text-sm mb-6 uppercase tracking-widest"><i class="fas fa-shield-check mr-2"></i>Enterprise Security</div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-6 tracking-tight">Secure Hosting for Node.js Applications</h2>
                    <p class="text-slate-600 mb-10 leading-relaxed text-lg">
                        Security should be part of the hosting environment from the moment a Node.js application goes live. cloudcarehost provides a secure foundation for hosting applications, helping protect websites, application data, and connections.
                    </p>
                    
                    <div class="space-y-6">
                        @foreach([
                            ['Free SSL Protection', 'Secure data transmitted between visitors and your Node.js application with SSL protection. HTTPS also helps establish a safer and more trusted experience for users.'],
                            ['Server-Level Security', 'Server infrastructure should be protected against common threats before they can affect hosted applications. Server-level security measures add an important layer of protection beyond application-level security.'],
                            ['Malware & Threat Protection', 'Security measures designed to detect and help prevent malicious activity can reduce the risk of threats affecting hosted applications and server resources.'],
                            ['Secure Application Environment', 'Keep Node.js applications running within a controlled hosting environment designed to separate application workloads and reduce unnecessary exposure to the underlying infrastructure.'],
                            ['Regular Infrastructure Monitoring', 'Ongoing monitoring helps identify infrastructure issues and unusual activity, allowing potential problems to be addressed before they have a larger impact on application availability.']
                        ] as $index => $item)
                        <div class="flex gap-5 group">
                            <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 shadow-sm flex items-center justify-center shrink-0 group-hover:bg-emerald-50 group-hover:border-emerald-300 transition-all duration-300">
                                <i class="fas fa-lock text-emerald-500 text-lg group-hover:scale-110 transition-transform"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 mb-2 text-lg group-hover:text-emerald-600 transition-colors">{{ $item[0] }}</h4>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item[1] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="flex justify-center w-full relative">
                    <div class="absolute inset-0 bg-gradient-to-tr from-emerald-100 to-transparent blur-3xl rounded-full"></div>
                    <div class="relative w-full max-w-md aspect-square bg-white border border-slate-200 rounded-3xl p-8 shadow-xl flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 border-2 border-emerald-200 rounded-3xl animate-[spin_10s_linear_infinite] scale-[1.1]"></div>
                        <i class="fas fa-shield-alt text-9xl text-emerald-500 drop-shadow-[0_0_30px_rgba(52,211,153,0.3)] z-10 relative"></i>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-50 to-transparent opacity-80 z-20"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 14. RELIABILITY --}}
    <section class="section-spacing bg-white border-b border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 text-center tracking-tight">Reliable Node.js Hosting for Business-Critical Applications</h2>
            <p class="text-center text-slate-600 max-w-3xl mx-auto mb-20 text-lg">
                For applications that customers and teams depend on, consistent availability matters. cloudcarehost provides a hosting environment designed to support dependable Node.js application operation.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-0 border-y border-slate-100 relative">
                <div class="absolute left-1/3 top-0 bottom-0 w-px bg-slate-100 hidden lg:block"></div>
                <div class="absolute right-1/3 top-0 bottom-0 w-px bg-slate-100 hidden lg:block"></div>
                <div class="absolute top-1/2 left-0 right-0 h-px bg-slate-100 hidden lg:block"></div>

                @foreach([
                    ['99.9% Uptime Target', 'When backed by cloudcarehost\'s actual service commitment, a 99.9% uptime target provides a clear benchmark for expected service availability. Always refer to the applicable SLA or terms for the exact uptime commitment and exclusions.', 'fa-clock'],
                    ['Infrastructure Monitoring', 'Continuous infrastructure monitoring helps identify server and network issues so potential problems can be investigated and addressed promptly.', 'fa-desktop'],
                    ['Server Reliability', 'Reliable server infrastructure provides a stable foundation for Node.js applications, helping them remain available during normal day-to-day workloads.', 'fa-server'],
                    ['Network Availability', 'A dependable network connection is essential for keeping applications accessible to users, APIs, and connected services.', 'fa-wifi'],
                    ['Technical Support', 'When hosting or application-related issues arise, technical support gives customers a place to turn for assistance with their hosting environment.', 'fa-headset'],
                    ['Backup Options', 'Where backup services are included with the selected cloudcarehost plan, they can provide an additional recovery option for application files and data.', 'fa-save']
                ] as $index => $item)
                <div class="p-10 hover:bg-slate-50 transition-colors group relative {{ $index < 3 ? 'border-b lg:border-b-0' : '' }} {{ $index % 3 !== 2 ? 'lg:border-r border-slate-100' : '' }} border-slate-100">
                    <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-200 flex items-center justify-center text-xl text-sky-600 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas {{ $item[2] }}"></i>
                    </div>
                    <h5 class="text-lg font-bold text-slate-900 mb-3">{{ $item[0] }}</h5>
                    <p class="text-sm text-slate-600 leading-relaxed font-medium">{{ $item[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 15. SCALE AS IT GROWS --}}
    <section class="section-spacing bg-sky-50 border-y border-slate-200 text-slate-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4IiBoZWlnaHQ9IjgiPgo8cmVjdCB3aWR0aD0iOCIgaGVpZ2h0PSI4IiBmaWxsPSIjZTBmMmVmIiAvPgo8cGF0aCBkPSJNMCAwbDhfOFpNOCAwTDBfOFoiIHN0cm9rZT0iI2JhZTZmZCIgc3Ryb2tlLXdpZHRoPSIxIiAvPgo8L3N2Zz4=')] opacity-50"></div>
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-white/50 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-sky-200/50 rounded-full blur-3xl"></div>
        
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1 relative h-full min-h-[400px]">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-white/50 rounded-full flex justify-center items-center backdrop-blur-md border border-white/80 animate-[pulse_4s_ease-in-out_infinite] shadow-lg">
                        <div class="w-48 h-48 bg-white/80 rounded-full flex justify-center items-center backdrop-blur-md shadow-inner">
                            <i class="fas fa-rocket text-8xl text-sky-500 drop-shadow-sm -rotate-45 hover:rotate-0 transition-transform duration-500"></i>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 tracking-tight">Scale Your Node.js Application as It Grows</h2>
                    <p class="text-lg text-slate-600 mb-10 leading-relaxed font-medium">
                        Your application's resource needs can change as traffic, users, and workloads increase. cloudcarehost lets you choose a plan that fits your current requirements and upgrade when your application needs more resources.
                    </p>
                    
                    <div class="space-y-4">
                        @foreach([
                            ['Start With the Resources You Need', 'Choose a plan that matches your application\'s CPU, RAM, storage, and expected traffic. This gives your project a suitable foundation without paying for resources it does not currently require.'],
                            ['Upgrade as Traffic Increases', 'More visitors and application activity can increase CPU usage, memory consumption, database requests, and overall server load. Upgrade your hosting plan when your application needs additional capacity.'],
                            ['Handle Growing Workloads', 'As your application develops, it may serve more users, process more API requests, run additional background tasks, or handle larger amounts of data.'],
                            ['Prepare for Sudden Traffic', 'A successful campaign, product launch, seasonal demand, or unexpected attention can bring a sudden increase in visitors. The right hosting resources can help your Node.js application continue handling higher traffic.']
                        ] as $item)
                        <div class="flex items-start gap-5 bg-white p-5 rounded-2xl border border-slate-200 hover:border-sky-300 hover:shadow-md transition-all shadow-sm">
                            <div class="w-10 h-10 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center shrink-0 font-bold text-xl"><i class="fas fa-arrow-trend-up"></i></div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg mb-1">{{ $item[0] }}</h4>
                                <p class="text-sm text-slate-600 font-medium">{{ $item[1] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 16. MIGRATION --}}
    <section class="section-spacing bg-white border-b border-slate-100 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-1/2 h-full bg-slate-50/50 -skew-x-12 translate-x-20"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 tracking-tight">Move Your Node.js Application to cloudcarehost</h2>
                <p class="text-lg text-slate-600 mb-8 font-medium">
                    Already running a Node.js application elsewhere? Move it to cloudcarehost without starting over. The migration process covers the key steps involved in transferring your application.
                </p>
                <div class="inline-flex items-center gap-3 bg-gradient-to-r from-sky-50 to-indigo-50 px-6 py-4 rounded-full shadow-sm border border-sky-100/50 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 rounded-full bg-sky-500 text-white flex items-center justify-center shrink-0 shadow-inner">
                        <i class="fas fa-gift text-lg"></i>
                    </div>
                    <div class="text-left">
                        <span class="block font-bold text-slate-800 text-sm">Free Migration Assistance:</span>
                        <span class="text-slate-600 text-xs font-medium">Available for eligible customers.</span>
                    </div>
                </div>
            </div>
            
            <div class="max-w-5xl mx-auto relative">
                <!-- Connecting Line -->
                <div class="absolute top-[45px] left-8 right-8 h-1 bg-slate-100 hidden md:block rounded-full"></div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-4 lg:gap-8">
                    @foreach([
                        ['Share Details', 'Provide the information needed to access your existing environment.', 'fa-clipboard-list'],
                        ['Transfer App', 'Files and supported database data are moved to our server.', 'fa-exchange-alt'],
                        ['Go Live', 'Test the application and update your domain\'s DNS records.', 'fa-rocket']
                    ] as $index => $item)
                    <div class="relative text-center group">
                        <div class="w-24 h-24 mx-auto bg-white rounded-full border-8 border-slate-50 flex items-center justify-center text-3xl text-slate-300 group-hover:text-sky-500 group-hover:border-sky-50 transition-all duration-300 relative z-10 shadow-sm group-hover:shadow-lg mb-6">
                            <i class="fas {{ $item[2] }}"></i>
                            <div class="absolute -top-2 -right-2 w-8 h-8 rounded-full bg-sky-500 text-white flex items-center justify-center text-sm font-bold border-2 border-white shadow-sm">{{ $index + 1 }}</div>
                        </div>
                        <h5 class="font-bold text-slate-900 mb-3 text-lg">{{ $item[0] }}</h5>
                        <p class="text-sm text-slate-600 font-medium px-4">{{ $item[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 17. WHY CHOOSE CLOUDCAREHOST --}}
    <section class="section-spacing bg-slate-50 border-b border-slate-200">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 tracking-tight">Why Choose cloudcarehost?</h2>
            <p class="text-slate-600 max-w-3xl mx-auto mb-16 text-lg font-medium">
                cloudcarehost combines the resources, tools, and support needed to run Node.js applications without adding unnecessary hosting complexity.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['Performance', 'fa-bolt', 'High-speed NVMe storage and capable CPU and RAM resources provide a strong foundation for responsive Node.js applications.', 'bg-amber-100 text-amber-600'],
                    ['Developer-Friendly', 'fa-laptop-code', 'Manage Node.js versions, npm packages, application settings, and deployment requirements from a practical hosting environment.', 'bg-indigo-100 text-indigo-600'],
                    ['Flexible Resources', 'fa-arrows-alt-v', 'Choose a plan that fits your current workload and upgrade when your application requires additional capacity.', 'bg-emerald-100 text-emerald-600'],
                    ['Security', 'fa-shield-alt', 'SSL protection and server-level security measures help create a safer environment for applications and user data.', 'bg-rose-100 text-rose-600'],
                    ['Expert Support', 'fa-headset', 'Get assistance with hosting-related questions and issues from a technical support team when help is needed.', 'bg-sky-100 text-sky-600'],
                    ['Reliable Infrastructure', 'fa-server', 'Dependable server and network infrastructure, combined with monitoring, helps keep Node.js applications consistently accessible.', 'bg-purple-100 text-purple-600']
                ] as $item)
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 text-left relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full {{ $item[3] }} opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="w-14 h-14 rounded-2xl {{ $item[3] }} flex items-center justify-center text-2xl mb-6 relative z-10 shadow-inner">
                        <i class="fas {{ $item[1] }}"></i>
                    </div>
                    <h5 class="text-xl font-bold text-slate-900 mb-3 relative z-10">{{ $item[0] }}</h5>
                    <p class="text-sm text-slate-600 leading-relaxed font-medium relative z-10">{{ $item[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 18. DATACENTER --}}
    <section class="section-spacing relative bg-white border-b border-slate-100 overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-10"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full max-w-4xl bg-sky-100/50 blur-[100px] rounded-full pointer-events-none"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10 text-center">
            <div class="inline-block px-4 py-1.5 rounded-full bg-sky-50 border border-sky-200 text-sky-600 font-bold text-sm mb-6 uppercase tracking-widest"><i class="fas fa-globe-americas mr-2"></i>Global Network</div>
            <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-12 tracking-tight">Data Centers Built for Speed</h2>
            
            <div class="max-w-4xl mx-auto relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-sky-200 via-indigo-200 to-purple-200 rounded-3xl blur opacity-30 group-hover:opacity-60 transition-opacity duration-500"></div>
                <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-3xl p-10 md:p-16 relative overflow-hidden shadow-xl">
                    <div class="absolute -right-20 -top-20 text-slate-50"><i class="fas fa-server text-[200px]"></i></div>
                    <div class="flex flex-col md:flex-row items-center gap-10 relative z-10">
                        <div class="w-32 h-32 shrink-0 bg-gradient-to-br from-sky-100 to-indigo-100 rounded-full flex items-center justify-center p-1 shadow-sm animate-[spin_10s_linear_infinite] border border-slate-200">
                            <div class="w-full h-full bg-white rounded-full flex items-center justify-center animate-[spin_10s_linear_infinite_reverse] shadow-inner">
                                <i class="fas fa-network-wired text-4xl text-sky-500"></i>
                            </div>
                        </div>
                        <div class="text-center md:text-left">
                            <h3 class="text-2xl font-bold text-slate-900 mb-4">Secure & Fast Infrastructure</h3>
                            <p class="text-slate-600 font-medium text-lg leading-relaxed mb-6">Our network of data centers ensures your Node.js hosting is delivered securely, with continuous performance monitoring and low latency connectivity to keep your applications fast for users around the world.</p>
                            <div class="flex flex-wrap justify-center md:justify-start gap-3">
                                <span class="px-3 py-1 bg-slate-50 rounded-lg text-sm text-sky-600 border border-slate-200 font-medium"><i class="fas fa-check mr-1"></i> Low Latency</span>
                                <span class="px-3 py-1 bg-slate-50 rounded-lg text-sm text-sky-600 border border-slate-200 font-medium"><i class="fas fa-check mr-1"></i> 24/7 Monitoring</span>
                                <span class="px-3 py-1 bg-slate-50 rounded-lg text-sm text-sky-600 border border-slate-200 font-medium"><i class="fas fa-check mr-1"></i> Redundant Power</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 19. WHICH PLAN --}}
    <section class="section-spacing bg-white border-b border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 text-center tracking-tight">Which Node.js Hosting Plan Should You Choose?</h2>
            <p class="text-center text-slate-600 max-w-3xl mx-auto mb-16 font-medium text-lg">
                The right Node.js hosting plan depends on your application's traffic, resource usage, and technical requirements. Choose based on what the application needs today, with enough room to accommodate expected growth.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                @foreach([
                    ['For Personal Projects', 'An entry-level Node.js hosting plan is usually sufficient for development projects, portfolios, testing environments, and applications with light traffic.', 'bg-sky-50', 'text-sky-600', 'border-sky-200', 'fa-user'],
                    ['For Business Applications', 'Choose a plan with more CPU, RAM, and storage when the application serves regular users, handles database activity, or supports important business operations.', 'bg-indigo-50', 'text-indigo-600', 'border-indigo-200', 'fa-briefcase'],
                    ['For Growing Applications', 'A higher-resource plan is a better fit when traffic, API requests, database activity, or application workloads are increasing, and the current plan is approaching its resource limits.', 'bg-emerald-50', 'text-emerald-600', 'border-emerald-200', 'fa-chart-line'],
                    ['For Resource-Intensive', 'Consider VPS hosting when the application requires dedicated virtualized resources, root access, custom server configurations, or greater control over the underlying environment.', 'bg-rose-50', 'text-rose-600', 'border-rose-200', 'fa-tachometer-alt']
                ] as $choose)
                <div class="bg-white rounded-3xl p-8 border hover:shadow-xl hover:-translate-y-2 transition-all duration-300 {{ $choose[4] }} relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 {{ $choose[2] }} rounded-bl-full -mr-8 -mt-8 transition-transform duration-500 group-hover:scale-110"></div>
                    <div class="w-14 h-14 rounded-2xl {{ $choose[2] }} flex items-center justify-center text-2xl mb-6 relative z-10">
                        <i class="fas {{ $choose[5] }} {{ $choose[3] }}"></i>
                    </div>
                    <h4 class="font-bold text-slate-900 mb-4 text-lg relative z-10">{{ $choose[0] }}</h4>
                    <p class="text-sm text-slate-600 leading-relaxed font-medium relative z-10">{{ $choose[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 20. TESTIMONIALS --}}
    <section class="section-spacing bg-slate-50 border-y border-slate-200 overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-slate-300 to-transparent"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-6 tracking-tight">What Customers Say</h2>
                <p class="text-lg text-slate-600 font-medium">Hear from developers and businesses using our Node.js hosting platform.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-shadow lg:translate-y-8">
                    <div class="flex text-amber-400 mb-5 text-sm gap-1"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-slate-600 font-medium mb-6 text-sm leading-relaxed">&quot;I moved a small Node.js application to cloudcarehost and the setup was fairly straightforward. I mainly appreciate that I can manage the application without having to spend time dealing with server configuration.&quot;</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center font-bold">D</div>
                        <div>
                            <div class="font-bold text-slate-900 text-sm">Daniel M.</div>
                            <div class="text-xs text-sky-600 font-bold uppercase tracking-wider">United Kingdom</div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-shadow lg:-translate-y-4">
                    <div class="flex text-amber-400 mb-5 text-sm gap-1"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-slate-600 font-medium mb-6 text-sm leading-relaxed">&quot;Our team needed a simple environment for a Node.js based internal application. The hosting has been stable so far, and support was helpful when we had a configuration question during setup.&quot;</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">P</div>
                        <div>
                            <div class="font-bold text-slate-900 text-sm">Priya S.</div>
                            <div class="text-xs text-indigo-600 font-bold uppercase tracking-wider">India</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-shadow lg:translate-y-12">
                    <div class="flex text-amber-400 mb-5 text-sm gap-1"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                    <p class="text-slate-600 font-medium mb-6 text-sm leading-relaxed">&quot;I was looking for something between basic web hosting and managing a VPS myself. cloudcarehost gave us the Node.js environment we needed without adding a lot of server administration to our workload.&quot;</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">M</div>
                        <div>
                            <div class="font-bold text-slate-900 text-sm">Michael R.</div>
                            <div class="text-xs text-emerald-600 font-bold uppercase tracking-wider">United States</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-shadow">
                    <div class="flex text-amber-400 mb-5 text-sm gap-1"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-slate-600 font-medium mb-6 text-sm leading-relaxed">&quot;We migrated an existing Node.js project and the process went smoothly. The application was tested before we switched the domain, which made the move much less stressful than I expected.&quot;</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-bold">L</div>
                        <div>
                            <div class="font-bold text-slate-900 text-sm">Lucas T.</div>
                            <div class="text-xs text-rose-600 font-bold uppercase tracking-wider">Germany</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 21. SUPPORT --}}
    <section class="section-spacing bg-white border-t border-slate-100 relative">
        <div class="absolute right-0 bottom-0 w-1/3 h-2/3 bg-sky-50 rounded-tl-full -z-0"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 relative">
                    <div class="inline-block px-4 py-1.5 rounded-full bg-sky-100 text-sky-600 font-bold text-sm mb-6 uppercase tracking-widest border border-sky-200">Customer Success</div>
                    <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-6 tracking-tight">Hosting Support When You Need It</h2>
                    <p class="text-slate-600 mb-6 text-lg font-medium leading-relaxed">Good web hosting is not only about the server. When you have a question, face a hosting issue, or need help with a website move, having access to useful support can save time and frustration.</p>
                    <p class="text-slate-600 mb-8 leading-relaxed">cloudcarehost provides support resources and technical assistance to help you manage your hosting account with greater confidence.</p>
                    <div class="flex gap-4">
                        <div class="flex -space-x-4">
                            <div class="w-12 h-12 rounded-full border-2 border-white bg-sky-200 flex items-center justify-center text-sky-700 font-bold shadow-sm">JD</div>
                            <div class="w-12 h-12 rounded-full border-2 border-white bg-indigo-200 flex items-center justify-center text-indigo-700 font-bold shadow-sm">SM</div>
                            <div class="w-12 h-12 rounded-full border-2 border-white bg-emerald-200 flex items-center justify-center text-emerald-700 font-bold shadow-sm">AR</div>
                            <div class="w-12 h-12 rounded-full border-2 border-white bg-rose-200 flex items-center justify-center text-rose-700 font-bold shadow-sm">KT</div>
                        </div>
                        <div class="flex flex-col justify-center">
                            <div class="text-sm font-bold text-slate-900">24/7 Expert Team</div>
                            <div class="flex text-amber-400 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6 relative">
                    @foreach([
                        ['24/7 Support', 'fa-clock', 'Get help around the clock when you need assistance with your hosting account, application setup, configuration, or common hosting-related issues.'],
                        ['Knowledge Base', 'fa-book', 'Find practical guides and answers for common hosting tasks, troubleshooting steps, app management, and other frequently asked questions.'],
                        ['Technical Assistance', 'fa-tools', 'When a hosting issue requires more than a quick guide, our support team can help investigate the problem and guide you toward a solution.'],
                        ['Migration Assistance', 'fa-exchange-alt', 'Moving from another hosting provider? Get assistance with the migration process, including application files, databases, and basic configuration.'],
                        ['Account Support', 'fa-user-circle', 'Need help managing your hosting account or understanding a hosting feature? Our team can assist with account-related questions and everyday tasks.']
                    ] as $index => $item)
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 {{ $index == 4 ? 'sm:col-span-2 text-center' : '' }}">
                        <div class="w-14 h-14 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-500 text-2xl mb-6 {{ $index == 4 ? 'mx-auto' : '' }}">
                            <i class="fas {{ $item[1] }}"></i>
                        </div>
                        <h4 class="font-bold text-slate-900 mb-3 text-lg">{{ $item[0] }}</h4>
                        <p class="text-sm text-slate-600 font-medium leading-relaxed">{{ $item[2] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 22. CONTACT US --}}
    <section class="section-spacing bg-white border-t border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="bg-gradient-to-r from-sky-50 to-indigo-50 border border-slate-200 rounded-3xl p-10 md:p-16 text-center text-slate-900 shadow-sm relative overflow-hidden group">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCI+CjxjaXJjbGUgY3g9IjIiIGN5PSIyIiByPSIyIiBmaWxsPSJyZ2JhKDAsMCwwLDAuMDMpIiAvPjwvc3ZnPg==')] opacity-50 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/50 rounded-full blur-3xl"></div>
                <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-white/50 rounded-full blur-3xl"></div>
                
                <div class="relative z-10 max-w-3xl mx-auto">
                    <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center text-4xl text-sky-500 mx-auto mb-8 border border-slate-200 shadow-sm group-hover:scale-110 transition-transform">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h2 class="text-3xl md:text-5xl font-extrabold mb-6 tracking-tight text-slate-900">Need Help Deciding?</h2>
                    <p class="text-slate-600 text-lg md:text-xl mb-10 leading-relaxed font-medium">Our expert support team is available around the clock to help with any questions you have about our Node.js hosting plans.</p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-3 bg-sky-500 text-white px-8 py-4 rounded-full font-bold text-lg shadow-md hover:shadow-xl hover:-translate-y-1 hover:bg-sky-600 transition-all">
                        Contact Us Today <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 23. FAQS --}}
    <section class="section-spacing bg-slate-50 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-white -skew-x-12 translate-x-20"></div>
        <div class="container max-w-screen-md mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                <div class="inline-block px-4 py-1.5 rounded-full bg-slate-200 text-slate-600 font-bold text-sm mb-4 uppercase tracking-widest border border-slate-300">Got Questions?</div>
                <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-6 tracking-tight">Frequently Asked Questions</h2>
            </div>
            
            <div class="space-y-6">
                @foreach([
                    ['Why Do I Need Node.js Hosting?', 'You need Node.js hosting when your website or application requires the Node.js runtime to execute JavaScript on the server. It provides an environment for running Node.js websites, APIs, backend services, real-time applications, and other server-side JavaScript projects.'],
                    ['Can I Host a Node.js Application on Shared Hosting?', 'Yes, a Node.js application can be hosted on shared hosting when the provider specifically supports Node.js and provides the required runtime and application management features. Not every shared hosting plan supports Node.js, so the hosting specifications should be checked before choosing a plan.'],
                    ['Does Node.js Hosting Support npm?', 'Yes, Node.js hosting can support npm, the standard package manager used with Node.js. npm allows developers to install and manage the packages and dependencies required by their applications.'],
                    ['Can I Host Multiple Node.js Applications?', 'Yes, multiple Node.js applications can be hosted on the same account when the hosting plan allows it and provides sufficient resources. The exact number depends on the provider\'s application limits, CPU, RAM, storage, and other account restrictions.'],
                    ['Is Node.js Hosting Suitable for Production Applications?', 'Yes, Node.js hosting can be suitable for production applications when the hosting environment provides the resources, runtime support, security, reliability, and management features the application requires. The appropriate plan depends on the application\'s traffic and workload.'],
                    ['Is Node.js Hosting Better Than VPS Hosting?', 'Neither is universally better. Node.js hosting is generally more convenient when you want a Node.js-ready environment with less server administration. A VPS is more suitable when you need root access, custom server configurations, or greater control over the underlying infrastructure.']
                ] as $index => $faq)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow overflow-hidden group">
                    <button class="w-full text-left px-8 py-6 font-bold text-slate-900 focus:outline-none flex justify-between items-center bg-white group-hover:text-sky-600 transition-colors" onclick="document.getElementById('faq-{{ $index }}').classList.toggle('hidden'); this.querySelector('.icon-wrap').classList.toggle('rotate-180'); this.querySelector('.icon-wrap').classList.toggle('bg-sky-500'); this.querySelector('.icon-wrap').classList.toggle('text-white'); this.querySelector('.icon-wrap').classList.toggle('bg-slate-100'); this.querySelector('.icon-wrap').classList.toggle('text-slate-400');">
                        <span class="text-lg">{{ $faq[0] }}</span>
                        <div class="icon-wrap w-8 h-8 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center transition-all duration-300">
                            <i class="fas fa-chevron-down text-sm"></i>
                        </div>
                    </button>
                    <div id="faq-{{ $index }}" class="hidden px-8 pb-6 text-slate-600 text-sm leading-relaxed font-medium">
                        {{ $faq[1] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const billingButtons = document.querySelectorAll('.billing-btn');
    const defaultPeriod = 'triennially';

    function safeQuerySelector(selector, parent = document) {
        try {
            return parent.querySelector(selector);
        } catch (e) {
            console.error('Error selecting element:', e);
            return null;
        }
    }

    function updatePrices(period) {
        billingButtons.forEach(btn => {
            if (btn && btn.dataset.period === period) {
                btn.classList.remove('bg-transparent', 'text-gray-600', 'bg-primary-hover', 'bg-primary', 'text-white');
                btn.classList.add('bg-primary-hover', 'text-white');
            } else if (btn) {
                btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white');
                btn.classList.add('bg-transparent', 'text-gray-600');
            }
        });

        const planCards = document.querySelectorAll('.plan-card');
        planCards.forEach(card => {
            if (!card) return;
            const priceElement = safeQuerySelector('.plan-price', card);
            const totalElement = safeQuerySelector('.plan-total', card);
            const originalPriceElement = safeQuerySelector('.original-price', card);
            const discountBadge = safeQuerySelector('.discount-badge', card);

            if (!priceElement || !totalElement || !originalPriceElement || !discountBadge) {
                return;
            }

            const curr = priceElement.dataset.curr;
            const monthlyPrice = parseFloat(priceElement.dataset.monthly);
            const periodPrice = parseFloat(priceElement.dataset[period]);

            if (isNaN(monthlyPrice) || isNaN(periodPrice)) {
                return;
            }

            let months = 1;
            if (period === 'annually') months = 12;
            if (period === 'biennially') months = 24;
            if (period === 'triennially') months = 36;
            
            const equivalentMonthlyPrice = (periodPrice / months).toFixed(2);
            priceElement.textContent = `${curr}${equivalentMonthlyPrice}`;
            
            if (totalElement.dataset[period]) {
                totalElement.textContent = totalElement.dataset[period];
            }
            
            if (originalPriceElement.dataset[period]) {
                originalPriceElement.textContent = originalPriceElement.dataset[period];
            } else {
                originalPriceElement.textContent = '';
            }

            if (period === 'monthly') {
                discountBadge.classList.add('hidden');
            } else {
                const fullPrice = monthlyPrice * months;
                const discountPercent = Math.round((1 - (periodPrice / fullPrice)) * 100);
                const discountPercentElement = safeQuerySelector('.discount-percent', discountBadge);
                if (discountPercentElement) {
                    discountPercentElement.textContent = discountPercent;
                }
                if (discountPercent > 0) {
                    discountBadge.classList.remove('hidden');
                } else {
                    discountBadge.classList.add('hidden');
                }
            }
        });
    }

    billingButtons.forEach(button => {
        if (button) {
            button.addEventListener('click', function () {
                const period = this.dataset.period;
                updatePrices(period);
            });
        }
    });

    if (billingButtons.length > 0) {
        updatePrices(defaultPeriod);
    }
});
</script>

<style>
.discount-badge.hidden {
    display: none !important;
}
</style>

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    {
      "@@type": "Question",
      "name": "Why Do I Need Node.js Hosting?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "You need Node.js hosting when your website or application requires the Node.js runtime to execute JavaScript on the server. It provides an environment for running Node.js websites, APIs, backend services, real-time applications, and other server-side JavaScript projects."
      }
    },
    {
      "@@type": "Question",
      "name": "Can I Host a Node.js Application on Shared Hosting?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes, a Node.js application can be hosted on shared hosting when the provider specifically supports Node.js and provides the required runtime and application management features. Not every shared hosting plan supports Node.js, so the hosting specifications should be checked before choosing a plan."
      }
    },
    {
      "@@type": "Question",
      "name": "Does Node.js Hosting Support npm?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes, Node.js hosting can support npm, the standard package manager used with Node.js. npm allows developers to install and manage the packages and dependencies required by their applications."
      }
    },
    {
      "@@type": "Question",
      "name": "Can I Host Multiple Node.js Applications?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes, multiple Node.js applications can be hosted on the same account when the hosting plan allows it and provides sufficient resources. The exact number depends on the provider's application limits, CPU, RAM, storage, and other account restrictions."
      }
    },
    {
      "@@type": "Question",
      "name": "Is Node.js Hosting Suitable for Production Applications?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes, Node.js hosting can be suitable for production applications when the hosting environment provides the resources, runtime support, security, reliability, and management features the application requires. The appropriate plan depends on the application's traffic and workload."
      }
    },
    {
      "@@type": "Question",
      "name": "Is Node.js Hosting Better Than VPS Hosting?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Neither is universally better. Node.js hosting is generally more convenient when you want a Node.js-ready environment with less server administration. A VPS is more suitable when you need root access, custom server configurations, or greater control over the underlying infrastructure."
      }
    }
  ]
}
</script>
@endpush
@include('hosting.partials.collection-plans')
</x-hosting-layout>