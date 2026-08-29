<x-hosting-layout title="Find, Register & Manage Your Perfect Domain Name" description="Search and secure your ideal domain name today with CloudCareHost. Simple domain management, transparent pricing, and 24/7 support.">
    @section('title', 'Domain Names | Register & Manage Domains - CloudCareHost')
    @section('meta_description', 'Search and register your perfect domain name. See our transparent domain pricing, easy management tools, and free 24/7 expert support.')

    <style>
        /* Ultra Premium Design System */
        .page-domains-unique {
            background-color: #030712;
            color: #f8fafc !important;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            position: relative;
        }

        /* Ambient Orbs */
        .ambient-orb {
            position: absolute;
            filter: blur(120px);
            opacity: 0.3;
            z-index: 0;
            border-radius: 50%;
            pointer-events: none;
        }

        /* Prevent Layout Leakage */
        .page-domains-unique h1, .page-domains-unique h2, .page-domains-unique h3, 
        .page-domains-unique h4, .page-domains-unique h5, .page-domains-unique h6 {
            color: #ffffff !important;
        }
        .page-domains-unique p, .page-domains-unique span, .page-domains-unique li {
            color: #94a3b8 !important;
        }
        .page-domains-unique strong {
            color: #f8fafc !important;
        }

        /* Hero */
        .hero-section {
            padding: 10rem 0 6rem 0;
            position: relative;
            background: radial-gradient(circle at 50% -20%, rgba(56, 189, 248, 0.15), transparent 60%);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            z-index: 10;
        }
        
        .grad-text {
            background: linear-gradient(135deg, #38bdf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Search input */
        .search-wrap { max-width: 800px; margin: 0 auto; position: relative; }
        .search-input {
            width: 100%;
            padding: 1.5rem 3rem 1.5rem 2rem;
            background: rgba(15, 23, 42, 0.7) !important;
            border: 2px solid rgba(255, 255, 255, 0.1) !important;
            color: #fff !important;
            border-radius: 99px;
            font-size: 1.25rem;
            backdrop-filter: blur(10px);
            transition: border-color 0.3s;
        }
        .search-input:focus { outline: none; border-color: #38bdf8 !important; }
        .search-btn {
            position: absolute;
            right: 8px; top: 8px; bottom: 8px;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            color: #fff !important;
            border-radius: 99px;
            padding: 0 2rem;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .search-btn:hover { transform: scale(1.05); box-shadow: 0 0 20px rgba(56, 189, 248, 0.4); }

        /* General Sections */
        .s-padding { padding: 6rem 0; position: relative; z-index: 10; border-bottom: 1px solid rgba(255,255,255,0.03); }

        /* Timeline Nodes (Section 3 & 8 & 10) */
        .timeline-node {
            display: flex; gap: 2rem; align-items: flex-start;
        }
        .node-circle {
            width: 4rem; height: 4rem; shrink-0;
            background: rgba(56, 189, 248, 0.1);
            border: 2px solid rgba(56, 189, 248, 0.3);
            border-radius: 50%; display: flex; center;
            color: #38bdf8 !important; font-size: 1.5rem; justify-content: center; align-items: center;
        }

        /* Abstract Bento Grid (Section 6 & 13) */
        .b-grid { display: grid; gap: 1.5rem; }
        
        .b-panel {
            background: linear-gradient(145deg, rgba(30,41,59,0.5), rgba(15,23,42,0.8));
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 1.5rem; padding: 2.5rem;
            position: relative; overflow: hidden;
        }
        .b-panel:hover { border-color: rgba(56,189,248,0.2); transform: translateY(-5px); transition: all 0.3s; }

        /* Tables (Section 5, 7, 15) */
        .dark-table { width: 100%; text-align: left; border-collapse: separate; border-spacing: 0; }
        .dark-table th { padding: 1.5rem 1rem; color: #cbd5e1 !important; border-bottom: 2px solid rgba(255,255,255,0.1); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        .dark-table td { padding: 1.5rem 1rem; color: #94a3b8 !important; border-bottom: 1px solid rgba(255,255,255,0.03); }
        .dark-table tr:hover td { background: rgba(56,189,248,0.02); }

        /* Bubbles (Section 4) */
        .ext-bubble {
            display: inline-flex; flex-direction: column; align-items: center; justify-content: center;
            width: 130px; height: 130px; border-radius: 50%;
            background: radial-gradient(circle at top right, rgba(56,189,248,0.1), rgba(0,0,0,0.5));
            border: 1px solid rgba(56,189,248,0.1);
        }

        /* FAQ (Section 19) */
        .faq-item { border-bottom: 1px solid rgba(255,255,255,0.05); }
        .faq-header { width: 100%; text-align: left; padding: 1.5rem 0; cursor: pointer; color: #fff !important; font-size: 1.1rem; font-weight: 500; display: flex; justify-content: space-between; }
        .faq-body { display: none; padding-bottom: 1.5rem; color: #94a3b8 !important; line-height: 1.7; }
    </style>

    <div class="page-domains-unique">

        <!-- Background Orbs -->
        <div class="ambient-orb" style="top: 10%; left: -10%; width: 50vw; height: 50vw; background: #3b82f6;"></div>
        <div class="ambient-orb" style="top: 40%; right: -20%; width: 60vw; height: 60vw; background: #8b5cf6;"></div>
        <div class="ambient-orb" style="bottom: 0%; left: 20%; width: 40vw; height: 40vw; background: #0ea5e9;"></div>

        <!-- Section 1: Hero -->
        <section class="hero-section">
            <div class="container mx-auto px-4 text-center max-w-screen-xl">
                <span class="inline-block py-1 px-4 border border-sky-500/30 rounded-full text-sky-400 !text-sky-400 font-bold tracking-widest text-xs uppercase mb-6 bg-sky-900/20">CloudCareHost Domains</span>
                <h1 class="text-5xl md:text-7xl font-black mb-6 uppercase tracking-tighter">Find, Register & Manage Your <br><span class="grad-text">Perfect Domain Name</span></h1>
                <p class="text-xl mb-12 max-w-2xl mx-auto">Launch your project with the perfect address. Secure your identity globally in seconds.</p>
                
                <div class="search-wrap">
                    <form action="{{ route('domain.search') }}" method="POST">
                        @csrf
                        <input type="text" name="domain" placeholder="Enter your domain idea..." class="search-input" required>
                        <button class="search-btn">Search Domains</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Section 2: Trust Strip -->
        <section class="bg-black/50 py-8 border-b border-white/5 relative z-10 backdrop-blur-md">
            <div class="container mx-auto px-4 max-w-screen-xl flex flex-wrap justify-between items-center gap-6">
                <div class="flex items-center gap-3 font-semibold uppercase tracking-wide"><i class="fas fa-check-circle text-sky-400 !text-sky-400"></i> <span class="!text-slate-300">Easy Domain Registration</span></div>
                <div class="flex items-center gap-3 font-semibold uppercase tracking-wide"><i class="fas fa-check-circle text-sky-400 !text-sky-400"></i> <span class="!text-slate-300">Simple Domain Management</span></div>
                <div class="flex items-center gap-3 font-semibold uppercase tracking-wide"><i class="fas fa-check-circle text-sky-400 !text-sky-400"></i> <span class="!text-slate-300">Transparent Pricing</span></div>
                <div class="flex items-center gap-3 font-semibold uppercase tracking-wide"><i class="fas fa-check-circle text-sky-400 !text-sky-400"></i> <span class="!text-slate-300">24/7 Expert Support</span></div>
            </div>
        </section>

        <!-- Section 3: Search for the Perfect Domain -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl font-black mb-6">Your Domain Name Starts Here</h2>
                    <p class="text-lg mb-10">We've engineered a lightning-fast registrar framework to get your ideas online immediately.</p>
                </div>
                <div class="flex flex-col gap-8 flex-grow">
                    <div class="timeline-node">
                        <div class="node-circle"><i class="fas fa-search"></i></div>
                        <div>
                            <h3 class="text-2xl font-bold mb-2">Search Your Preferred Domain Name</h3>
                            <p>Our instant lookup API checks global ICANN databases to ensure 100% availability data.</p>
                        </div>
                    </div>
                    <div class="timeline-node">
                        <div class="node-circle"><i class="fas fa-globe"></i></div>
                        <div>
                            <h3 class="text-2xl font-bold mb-2">Explore Available Domain Extensions</h3>
                            <p>Get creative with .tech, .io, .shop, and hundreds of localized TLDs to stand out.</p>
                        </div>
                    </div>
                    <div class="timeline-node">
                        <div class="node-circle"><i class="fas fa-bolt"></i></div>
                        <div>
                            <h3 class="text-2xl font-bold mb-2">Register Your Domain in Minutes</h3>
                            <p>Lock down your digital trademark before competitors do with our rapid checkout process.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 4: Popular Domain Extensions -->
        <section class="s-padding bg-slate-900/20">
            <div class="container mx-auto px-4 max-w-screen-xl text-center">
                <h2 class="text-4xl font-black mb-12">Choose the Right Domain Extension for Your Website</h2>
                <div class="flex flex-wrap justify-center gap-8">
                    <div class="ext-bubble"><span class="text-3xl font-black !text-white">.com</span></div>
                    <div class="ext-bubble"><span class="text-3xl font-black !text-white">.in</span></div>
                    <div class="ext-bubble"><span class="text-3xl font-black !text-white">.net</span></div>
                    <div class="ext-bubble"><span class="text-3xl font-black !text-white">.org</span></div>
                    <div class="ext-bubble"><span class="text-3xl font-black !text-white">.io</span></div>
                    <div class="ext-bubble"><span class="text-3xl font-black !text-white">.co</span></div>
                    <div class="ext-bubble"><span class="text-3xl font-black !text-white">.shop</span></div>
                    <div class="ext-bubble"><span class="text-3xl font-black !text-white">.online</span></div>
                </div>
            </div>
        </section>

        <!-- Section 5: Domain Extension by Use Case -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-lg">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-black mb-4">Which Domain Extension Is Right for You?</h2>
                    <p class="text-lg">Different industries benefit from specialized suffixes.</p>
                </div>
                <div class="b-panel !p-0">
                    <table class="dark-table">
                        <thead>
                            <tr><th>Website Type</th><th>Recommended Domain Extensions</th></tr>
                        </thead>
                        <tbody>
                            <tr><td><strong class="!text-white">Business Website</strong></td><td>.com, .co, .net, .biz</td></tr>
                            <tr><td><strong class="!text-white">Indian Business</strong></td><td>.in, .co.in, .bharat</td></tr>
                            <tr><td><strong class="!text-white">Online Store</strong></td><td>.shop, .store, .com, .online</td></tr>
                            <tr><td><strong class="!text-white">Technology Startup</strong></td><td>.io, .ai, .tech, .dev</td></tr>
                            <tr><td><strong class="!text-white">Personal Brand</strong></td><td>.me, .name, .pro, .blog</td></tr>
                            <tr><td><strong class="!text-white">Blog</strong></td><td>.blog, .com, .net, .info</td></tr>
                            <tr><td><strong class="!text-white">Non-Profit</strong></td><td>.org, .foundation, .earth</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Section 6: Why Register With Cloudcarehost -->
        <section class="s-padding bg-slate-900/20">
            <div class="container mx-auto px-4 max-w-screen-xl">
                <h2 class="text-4xl font-black mb-12 text-center">Everything You Need to Manage Your Domain in One Place</h2>
                
                <div class="b-grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4">
                    @foreach([
                        ['Simple Domain Management', 'fa-sliders-h'],
                        ['Easy DNS Management', 'fa-sitemap'],
                        ['Domain Transfer Support', 'fa-exchange-alt'],
                        ['Domain Renewal Management', 'fa-sync'],
                        ['Domain Security Features', 'fa-shield-alt'],
                        ['Multiple Domain Extensions', 'fa-cubes'],
                        ['Expert Support', 'fa-headset'],
                        ['One Account for Your Online Services', 'fa-server']
                    ] as $ben)
                    <div class="b-panel flex flex-col justify-center items-center text-center">
                        <i class="fas {{ $ben[1] }} text-3xl !text-sky-400 mb-4"></i>
                        <h3 class="text-lg font-bold !text-slate-200">{{ $ben[0] }}</h3>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section 7: Pricing -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-lg text-center">
                <h2 class="text-4xl font-black mb-12">Clear Domain Pricing Without Confusion</h2>
                <div class="b-panel !p-0">
                    <table class="dark-table w-full text-center">
                        <thead>
                            <tr>
                                <th class="!text-left">Extension</th>
                                <th>Registration</th>
                                <th>Renewal</th>
                                <th>Transfer</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($tldPricing) && count($tldPricing) > 0)
                                @php $c=0; @endphp
                                @foreach($tldPricing as $t)
                                @if($c<8)
                                <tr>
                                    <td class="!text-left font-black text-xl uppercase !text-white">.{{ trim($t->tld, '.') }}</td>
                                    <td class="font-bold !text-sky-400">${{ $t->price }}</td>
                                    <td>${{ $t->price }}</td>
                                    <td>${{ $t->price }}</td>
                                </tr>
                                @endif
                                @php $c++; @endphp
                                @endforeach
                            @else
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.COM</td><td class="font-bold !text-sky-400">$14.00</td><td>$14.00</td><td>$14.00</td></tr>
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.NET</td><td class="font-bold !text-sky-400">$15.00</td><td>$15.00</td><td>$15.00</td></tr>
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.IN</td><td class="font-bold !text-sky-400">$7.00</td><td>$7.00</td><td>$7.00</td></tr>
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.ORG</td><td class="font-bold !text-sky-400">$16.00</td><td>$16.00</td><td>$16.00</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Section 8: How to Register -->
        <section class="s-padding bg-slate-900/20">
            <div class="container mx-auto px-4 max-w-screen-xl">
                <h2 class="text-4xl font-black mb-16 text-center">How to Register a Domain Name with CloudCareHost</h2>
                
                <div class="grid md:grid-cols-4 gap-8 relative">
                    <div class="hidden md:block absolute top-[25%] left-0 right-0 h-1 bg-white/5 -z-10"></div>
                    @foreach([
                        ['01', 'Search for Your Domain'],
                        ['02', 'Choose an Available Extension'],
                        ['03', 'Complete Your Registration'],
                        ['04', 'Manage Your Domain']
                    ] as $step)
                    <div class="text-center px-4">
                        <div class="w-16 h-16 rounded-full bg-slate-800 border-2 border-sky-400 mx-auto flex items-center justify-center font-black text-2xl !text-white mb-6">{{ $step[0] }}</div>
                        <p class="font-bold text-lg leading-tight !text-slate-300">{{ $step[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section 9: Hosting Plans Free Domain -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl">
                <div class="bg-gradient-to-r from-sky-900/50 to-indigo-900/50 border border-sky-500/20 rounded-3xl p-12 text-center md:text-left flex flex-col md:flex-row items-center justify-between gap-8 h-full">
                    <div>
                        <h2 class="text-3xl md:text-5xl font-black mb-4">Get Your Domain Free with our Hosting Plan</h2>
                        <p class="text-xl max-w-2xl">Bundle your domain registration with our yearly web hosting plans and we will waive the registration fee entirely.</p>
                    </div>
                    <a href="{{ route('hosting.shared') }}" class="search-btn !static px-8 py-4 inline-block whitespace-nowrap">View Plans</a>
                </div>
            </div>
        </section>

        <!-- Section 10: Domain Transfer -->
        <section class="s-padding bg-slate-900/20">
            <div class="container mx-auto px-4 max-w-screen-xl grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <img src="{{ asset('images/shared_hero.png') }}" class="rounded-3xl border border-white/10 opacity-70 filter mix-blend-screen" alt="">
                </div>
                <div>
                    <h2 class="text-4xl font-black mb-6">Transfer Your Domain to CloudCareHost</h2>
                    <h3 class="text-2xl font-bold mb-8 text-sky-400 !text-sky-400">How Domain Transfer Works</h3>
                    <div class="flex flex-col gap-6">
                        <div class="timeline-node"><div class="node-circle !w-10 !h-10 border-none bg-sky-500/20 text-sm">1</div><div class="pt-2">Unlock your existing domain at current registrar</div></div>
                        <div class="timeline-node"><div class="node-circle !w-10 !h-10 border-none bg-sky-500/20 text-sm">2</div><div class="pt-2">Get the authorization or EPP code</div></div>
                        <div class="timeline-node"><div class="node-circle !w-10 !h-10 border-none bg-sky-500/20 text-sm">3</div><div class="pt-2">Start the transfer request with CloudCareHost</div></div>
                        <div class="timeline-node"><div class="node-circle !w-10 !h-10 border-none bg-sky-500/20 text-sm">4</div><div class="pt-2">Complete required approvals via email</div></div>
                        <div class="timeline-node"><div class="node-circle !w-10 !h-10 border-none bg-sky-500/20 text-sm">5</div><div class="pt-2">Manage your domain from CloudCareHost Dashboard</div></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 11 & 12: Management & Security -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl grid lg:grid-cols-2 gap-16">
                
                <!-- 11 -->
                <div>
                    <h2 class="text-4xl font-black mb-8">Manage Your Domain with Confidence</h2>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach(['DNS Records', 'Nameserver Management', 'Domain Renewal', 'Domain Transfer', 'Registration Management', 'Domain Settings'] as $t)
                        <div class="bg-white/5 border border-white/5 rounded-xl p-4 flex items-center gap-3">
                            <i class="fas fa-check text-sky-400 !text-sky-400"></i><span class="!text-slate-200 font-medium">{{ $t }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- 12 -->
                <div>
                    <h2 class="text-4xl font-black mb-8">Protect Your Domain and Identity</h2>
                    <ul class="space-y-6 list-none p-0 relative border-l-2 border-slate-700 ml-4 pl-8">
                        <li class="relative before:absolute before:-left-10 before:top-2 before:w-4 before:h-4 before:bg-sky-500 before:rounded-full">
                            <strong class="block text-xl mb-1">Domain Ownership</strong>
                            Maintained exclusively by you.
                        </li>
                        <li class="relative before:absolute before:-left-10 before:top-2 before:w-4 before:h-4 before:bg-sky-500 before:rounded-full">
                            <strong class="block text-xl mb-1">Account Security</strong>
                            Two-factor authentication hooks protecting endpoints.
                        </li>
                        <li class="relative before:absolute before:-left-10 before:top-2 before:w-4 before:h-4 before:bg-sky-500 before:rounded-full">
                            <strong class="block text-xl mb-1">Domain Renewal</strong>
                            Auto-billing logic to circumvent expiration losses.
                        </li>
                        <li class="relative before:absolute before:-left-10 before:top-2 before:w-4 before:h-4 before:bg-sky-500 before:rounded-full">
                            <strong class="block text-xl mb-1">Unauthorized Transfers</strong>
                            Registrar-level transit locks.
                        </li>
                    </ul>
                </div>

            </div>
        </section>

        <!-- Section 13: Cross Sell -->
        <section class="s-padding bg-slate-900/20">
            <div class="container mx-auto px-4 max-w-screen-xl text-center">
                <h2 class="text-4xl font-black mb-12">Your Domain Is Only the Beginning</h2>
                
                <div class="grid md:grid-cols-4 gap-4">
                    <div class="p-8 border-y-4 border-sky-500 bg-slate-800/30">
                        <h3 class="text-xl font-bold mb-3 !text-white">Connect Your Domain to Web Hosting</h3>
                        <p class="text-sm">Link right to our SSD NVMe shared servers instantly.</p>
                    </div>
                    <div class="p-8 border-y-4 border-purple-500 bg-slate-800/30">
                        <h3 class="text-xl font-bold mb-3 !text-white">Build a WordPress Website</h3>
                        <p class="text-sm">Use our 1-click WP launcher directly connected to your domain.</p>
                    </div>
                    <div class="p-8 border-y-4 border-emerald-500 bg-slate-800/30">
                        <h3 class="text-xl font-bold mb-3 !text-white">Create Your Website with AI</h3>
                        <p class="text-sm">Generate your startup landing page dynamically.</p>
                    </div>
                    <div class="p-8 border-y-4 border-orange-500 bg-slate-800/30">
                        <h3 class="text-xl font-bold mb-3 !text-white">Scale Your Online Project</h3>
                        <p class="text-sm">Hook your domain up to Dedicated Servers when traffic spikes.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 14: Guide -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-lg">
                <h2 class="text-4xl font-black mb-12 text-center">How to Choose the Right Domain Name</h2>
                
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="b-panel !p-6 border-l-4 !border-l-sky-500"><h3 class="text-lg font-bold !text-slate-200">Keep Your Domain Name Short and Memorable</h3></div>
                    <div class="b-panel !p-6 border-l-4 !border-l-indigo-500"><h3 class="text-lg font-bold !text-slate-200">Choose a Domain Name That Matches Your Brand</h3></div>
                    <div class="b-panel !p-6 border-l-4 !border-l-purple-500"><h3 class="text-lg font-bold !text-slate-200">Avoid Unnecessary Numbers and Hyphens</h3></div>
                    <div class="b-panel !p-6 border-l-4 !border-l-pink-500"><h3 class="text-lg font-bold !text-slate-200">Choose an Extension Based on Your Audience</h3></div>
                    <div class="b-panel !p-6 border-l-4 !border-l-rose-500"><h3 class="text-lg font-bold !text-slate-200">Check Domain Availability Before Building Your Brand</h3></div>
                    <div class="b-panel !p-6 border-l-4 !border-l-orange-500"><h3 class="text-lg font-bold !text-slate-200">Consider Registering Important Domain Variations</h3></div>
                </div>
            </div>
        </section>

        <!-- Section 15: Vs Table -->
        <section class="s-padding bg-slate-900/20">
            <div class="container mx-auto px-4 max-w-screen-lg">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-black mb-6">What Is the Difference Between a Domain Name and Web Hosting?</h2>
                </div>
                <div class="b-panel !p-0 overflow-x-auto mb-10">
                    <table class="dark-table">
                        <thead><tr><th>Domain Name</th><th>Web Hosting</th></tr></thead>
                        <tbody>
                            <tr><td><strong class="!text-white">Your website's address</strong></td><td>The infrastructure that stores website files</td></tr>
                            <tr><td><strong class="!text-white">Example: yourbrand.com</strong></td><td>The server where your website runs</td></tr>
                            <tr><td><strong class="!text-white">Helps users find your website</strong></td><td>Makes website content accessible online</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="text-center">
                    <a href="{{ route('hosting.shared') }}" class="search-btn !static px-8 py-4 inline-block">Explore Hosting Plans</a>
                </div>
            </div>
        </section>

        <!-- Section 16 & 17: Use Cases & Why Choose -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl grid lg:grid-cols-2 gap-16">
                
                <!-- 16 -->
                <div>
                    <h2 class="text-3xl font-black mb-8">Domains for Every Online Project</h2>
                    <div class="flex flex-col gap-4">
                        @foreach([
                            ['Domain for a Business Website', '.com / .co', 'Shared Hosting'],
                            ['Domain for an Online Store', '.shop', 'WooCommerce Hosting'],
                            ['Domain for a Personal Website', '.me', 'WordPress Hosting'],
                            ['Domain for a Startup', '.io', 'VPS Server'],
                            ['Domain for a Blog', '.blog', 'WordPress Hosting'],
                            ['Domain for an Agency', '.agency', 'Dedicated Server']
                        ] as $uc)
                        <div class="flex justify-between items-center bg-white/5 border border-white/5 p-4 rounded-xl text-sm md:text-base">
                            <span class="font-bold !text-white">{{ $uc[0] }}</span>
                            <div class="text-right flex items-center md:gap-4 flex-col md:flex-row">
                                <span class="text-sky-400 !text-sky-400">{{ $uc[1] }}</span>
                                <span class="bg-black/30 px-3 py-1 rounded-full text-xs hidden sm:block !text-slate-400 border border-white/5">{{ $uc[2] }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- 17 -->
                <div>
                    <h2 class="text-3xl font-black mb-8">Why Choose CloudCareHost for Your Domain and Online Services?</h2>
                    <div class="flex flex-wrap gap-3">
                        @foreach(['Customer Support Availability', 'Secure Payment Methods', 'Clear Registration & Renewal Information', 'Simple Domain Management', 'Hosting & Website Solutions', 'Expert Assistance'] as $tag)
                        <span class="px-5 py-3 border border-sky-500/30 rounded-full font-medium !text-sky-300">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>

            </div>
        </section>

        <!-- Section 18: Testimonials -->
        <section class="s-padding bg-slate-900/20">
            <div class="container mx-auto px-4 max-w-screen-xl text-center">
                <h2 class="text-4xl font-black mb-12">Customer Success Stories</h2>
                <div class="grid md:grid-cols-3 gap-8 text-left">
                    <div class="b-panel bg-white/5">
                        <div class="flex gap-1 text-yellow-500 mb-4 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="mb-4 italic">"I registered my agency domain and the DNS was propagated nearly instantly. Support is blazing fast."</p>
                        <h4 class="font-bold text-white">— Jessica T.</h4>
                    </div>
                    <div class="b-panel bg-white/5">
                        <div class="flex gap-1 text-yellow-500 mb-4 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="mb-4 italic">"Their pricing transparency is what kept me here. No sneaky second year price hikes on my domains."</p>
                        <h4 class="font-bold text-white">— Marcus R.</h4>
                    </div>
                    <div class="b-panel bg-white/5">
                        <div class="flex gap-1 text-yellow-500 mb-4 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="mb-4 italic">"Moved 40 domains over to their portal. The bulk transfer tool actually works flawlessly."</p>
                        <h4 class="font-bold text-white">— David K.</h4>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 19: FAQ -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-md">
                <h2 class="text-4xl font-black mb-12 text-center">FAQ Section</h2>
                <div class="b-panel">
                    @foreach([
                        ['What is a domain name?', 'A domain name is your website’s address on the internet.'],
                        ['How do I register a domain name?', 'Use our search bar, find an available extension, and proceed to checkout.'],
                        ['Can I buy a domain without web hosting?', 'Yes, you can register a domain to park it or connect it elsewhere.'],
                        ['How long can I register a domain for?', 'Usually 1 to 10 years depending on the extension rules.'],
                        ['What happens when my domain expires?', 'It goes offline and eventually gets released back to the public market.'],
                        ['Can I transfer my domain to CloudCareHost?', 'Yes, easily. Unlock it at your current host and provide the EPP code.'],
                        ['Do I need a .com domain?', 'No, there are hundreds of other extensions perfectly valid. .com is just standard.'],
                        ['Is .in good for an Indian business?', 'Yes, it specifically signals to search engines and users that you operate locally.'],
                        ['What is the difference between a domain name and a website?', 'The domain is the address. The website is the content you view.'],
                        ['Can I connect my domain to WordPress?', 'Yes, within two clicks via our control panel.']
                    ] as $faq)
                    <div class="faq-item">
                        <button class="faq-header" onclick="let b=this.nextElementSibling; b.style.display=b.style.display==='block'?'none':'block';">
                            {{ $faq[0] }} <i class="fas fa-chevron-down !text-sky-400"></i>
                        </button>
                        <div class="faq-body">{{ $faq[1] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

    </div>
</x-hosting-layout>
