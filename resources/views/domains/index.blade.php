<x-hosting-layout title="Find, Register & Manage Your Perfect Domain Name" description="Search and secure your ideal domain name today with cloudcarehost. Simple domain management, transparent pricing, and 24/7 support.">
    @section('title', 'Domain Names | Register & Manage Domains - cloudcarehost')
    @section('meta_description', 'Search and register your perfect domain name. See our transparent domain pricing, easy management tools, and free 24/7 expert support.')

    <style>
        /* Ultra Premium Design System */
        .page-domains-unique, 
        .page-domains-unique h1, .page-domains-unique h2, .page-domains-unique h3, 
        .page-domains-unique h4, .page-domains-unique h5, .page-domains-unique h6,
        .page-domains-unique p, .page-domains-unique span, .page-domains-unique a, 
        .page-domains-unique li, .page-domains-unique button, .page-domains-unique input, 
        .page-domains-unique td, .page-domains-unique th, .page-domains-unique strong,
        .page-domains-unique div {
            font-family: 'Poppins', sans-serif !important;
        }
        
        .page-domains-unique i {
            font-family: "Font Awesome 5 Free", "Font Awesome 6 Free", sans-serif !important;
        }

        .page-domains-unique {
            background-color: #030712;
            color: #f8fafc !important;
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
            padding: 1.5rem 13rem 1.5rem 2rem;
            background: rgba(15, 23, 42, 0.7) !important;
            border: 2px solid rgba(255, 255, 255, 0.1) !important;
            color: #fff !important;
            border-radius: 99px;
            font-size: 1.1rem;
            backdrop-filter: blur(10px);
            transition: border-color 0.3s;
        }
        .search-input:focus { outline: none; border-color: #0EA5E9 !important; }
        .search-btn {
            position: absolute;
            right: 8px; top: 8px; bottom: 8px;
            background: #0EA5E9;
            color: #fff !important;
            border-radius: 99px;
            padding: 0 1.5rem;
            font-weight: bold;
            border: 1px solid #0EA5E9;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .search-btn:hover { transform: scale(1.05); background: #0284c7; border-color: #0284c7; box-shadow: 0 0 20px rgba(14, 165, 233, 0.4); }

        @media (max-width: 768px) {
            .search-wrap form { display: flex; flex-direction: column; gap: 0.5rem; }
            .search-input { padding: 1rem 1.5rem; border-radius: 1rem; font-size: 1rem; }
            .search-btn { position: static; width: 100%; padding: 1rem; border-radius: 1rem; }
        }

        /* General Sections */
        .s-padding { padding: 6rem 0; position: relative; z-index: 10; }

        /* Timeline Nodes (Section 3 & 8 & 10) */
        .timeline-node {
            display: flex; gap: 2rem; align-items: flex-start;
        }
        .node-circle {
            width: 4rem; height: 4rem; flex-shrink: 0;
            background: rgba(14, 165, 233, 0.1);
            border: 1px solid #0EA5E9;
            border-radius: 50%; display: flex; justify-content: center; align-items: center;
            color: #0EA5E9 !important; font-size: 1.5rem;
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

        /* FAQ component uses inline Tailwind utility classes */
    </style>

    <div class="page-domains-unique">

        <!-- Background Orbs -->
        <div class="ambient-orb" style="top: 10%; left: -10%; width: 50vw; height: 50vw; background: #3b82f6;"></div>
        <div class="ambient-orb" style="top: 40%; right: -20%; width: 60vw; height: 60vw; background: #8b5cf6;"></div>
        <div class="ambient-orb" style="bottom: 0%; left: 20%; width: 40vw; height: 40vw; background: #0ea5e9;"></div>

        <!-- Section 1: Hero -->
        <section class="hero-section">
            <div class="container mx-auto px-4 text-center max-w-screen-xl">
                <span class="inline-block py-1 px-4 border border-sky-500/30 rounded-full text-sky-400 !text-sky-400 font-bold tracking-widest text-xs uppercase mb-6 bg-sky-900/20">cloudcarehost Domains</span>
                <h1 class="text-5xl md:text-7xl font-black mb-6 uppercase tracking-tighter">Find & Register Your <br><span class="grad-text">Perfect Domain</span></h1>
                <p class="text-xl mb-12 max-w-2xl mx-auto">Search for your ideal domain, check its availability, and register it with cloudcarehost. Choose from popular domain extensions, manage your domain settings with ease, and keep everything in one place.</p>
                
                <div class="search-wrap">
                    <form id="domainSearchForm" action="{{ route('domain.search') }}" method="POST">
                        @csrf
                        <input type="text" id="domainInput" name="domain" placeholder="Enter a name that reflects your brand..." class="search-input" required>
                        <button type="submit" id="searchSubmitBtn" class="search-btn flex items-center justify-center">
                            <span class="btn-text !text-white">Search Your Domain</span>
                            <i class="fas fa-spinner fa-spin hidden loader-icon ml-2 !text-white"></i>
                        </button>
                    </form>
                </div>

                <!-- Domain Search Results Display -->
                <div id="domainResultsContainer" class="hidden mt-8 text-left max-w-4xl mx-auto rounded-3xl bg-slate-900 shadow-2xl shadow-sky-900/20 border border-sky-500/30 p-4 md:p-6 overflow-hidden">
                    <h3 class="text-lg font-bold text-slate-300 mb-3 px-2">Search Result</h3>
                    <div id="mainResult" class="flex flex-col md:flex-row items-center justify-between p-4 md:p-6 rounded-2xl bg-black/40 border border-white/5 mb-6 gap-4">
                        <!-- main result -->
                    </div>
                    
                    <h4 class="text-lg font-bold mb-3 px-2 text-slate-300">Available Alternative Domains</h4>
                    <div id="suggestionsList" class="space-y-3">
                        <!-- suggestions -->
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 2: Trust Strip -->
        <section class="py-8 relative z-10">
            <div class="container mx-auto px-4 max-w-screen-xl flex flex-wrap justify-center sm:justify-between items-center gap-6">
                <div class="flex items-center gap-3 font-semibold uppercase tracking-wide"><i class="fas fa-check-circle text-sky-400 !text-sky-400"></i> <span class="!text-slate-300">Easy Domain Registration</span></div>
                <div class="flex items-center gap-3 font-semibold uppercase tracking-wide"><i class="fas fa-check-circle text-sky-400 !text-sky-400"></i> <span class="!text-slate-300">Simple Domain Management</span></div>
                <div class="flex items-center gap-3 font-semibold uppercase tracking-wide"><i class="fas fa-check-circle text-sky-400 !text-sky-400"></i> <span class="!text-slate-300">Transparent Pricing</span></div>
                <div class="flex items-center gap-3 font-semibold uppercase tracking-wide"><i class="fas fa-check-circle text-sky-400 !text-sky-400"></i> <span class="!text-slate-300">Straightforward Renewals</span></div>
            </div>
        </section>

        <!-- Section 3: Search for the Perfect Domain -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl font-black mb-6">Your Domain Name Starts Here</h2>
                    <p class="text-lg mb-10">A good domain starts with a simple search. Enter your preferred name, check which extensions are available, and choose the domain that best represents your business, project, or personal brand.</p>
                </div>
                <div class="flex flex-col gap-8 flex-grow">
                    <div class="timeline-node">
                        <div class="node-circle"><i class="fas fa-search"></i></div>
                        <div>
                            <h3 class="text-2xl font-bold mb-2">Search Your Preferred Domain Name</h3>
                            <p>Enter a name that reflects your brand, business, or website idea to check its availability. If your first choice is unavailable, try a different variation or explore another extension that suits your name.</p>
                        </div>
                    </div>
                    <div class="timeline-node">
                        <div class="node-circle"><i class="fas fa-globe"></i></div>
                        <div>
                            <h3 class="text-2xl font-bold mb-2">Explore Available Domain Extensions</h3>
                            <p>Pick an extension that makes sense for your website and audience. Popular choices such as .com and .net can work well for a broad audience, while country-specific and industry-focused extensions can give your domain a more relevant identity.</p>
                        </div>
                    </div>
                    <div class="timeline-node">
                        <div class="node-circle"><i class="fas fa-bolt"></i></div>
                        <div>
                            <h3 class="text-2xl font-bold mb-2">Register Your Domain in Minutes</h3>
                            <p>Found the right domain? Complete your registration with the required details and payment, then manage the domain from your cloudcarehost account. From there, you can access its essential settings and keep your domain information organized in one place.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 4: Popular Domain Extensions -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl text-center">
                <h2 class="text-4xl font-black mb-6">Choose the Right Domain Extension for Your Website</h2>
                <p class="text-lg mb-12 max-w-4xl mx-auto">Your domain extension is more than the letters after your domain name. It can tell visitors what your website is about, where your business operates, or what type of organization you represent.<br><br>cloudcarehost offers a range of popular domain extensions, so you can choose one that fits your brand rather than settling for the first available option.</p>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-12">
                    @foreach([
                        ['.com', 'A widely recognized choice for businesses, brands, and websites serving a broad audience.'],
                        ['.in', 'A strong choice for businesses, organizations, and individuals targeting customers in India.'],
                        ['.net', 'Traditionally associated with internet, technology, networking, and digital services, while also suitable for other websites.'],
                        ['.org', 'Commonly used by non-profits, communities, foundations, and organizations built around a cause or public purpose.'],
                        ['.io', 'Popular among technology companies, SaaS businesses, startups, and developer-focused products.'],
                        ['.co', 'A short, modern option often chosen by businesses, startups, and growing brands.'],
                        ['.shop', 'Designed for online stores and ecommerce brands that want their domain to clearly reflect what they sell.'],
                        ['.online', 'A flexible extension for businesses, creators, services, communities, and projects that operate primarily online.']
                    ] as $ext)
                    <div class="flex flex-col items-center text-center">
                        <div class="ext-bubble mb-6"><span class="text-3xl font-black !text-white">{{ $ext[0] }}</span></div>
                        <p class="text-sm px-4">{{ $ext[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section 5: Domain Extension by Use Case -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-lg">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-black mb-4">Which Domain Extension Is Right for You?</h2>
                    <p class="text-lg">There is no single domain extension that works best for every website. The right choice depends on your audience, business type, location, and how you want people to perceive your brand.</p>
                </div>
                <div class="b-panel !p-0 mb-8">
                    <table class="dark-table">
                        <thead>
                            <tr><th>Website Type</th><th>Recommended Domain Extensions</th></tr>
                        </thead>
                        <tbody>
                            <tr><td><strong class="!text-white">Business Website</strong></td><td>.com, .co, .net</td></tr>
                            <tr><td><strong class="!text-white">Business Targeting India</strong></td><td>.in, .com</td></tr>
                            <tr><td><strong class="!text-white">Online Store</strong></td><td>.shop, .com, .co, .online</td></tr>
                            <tr><td><strong class="!text-white">Technology Startup</strong></td><td>.com, .io, .co, .net</td></tr>
                            <tr><td><strong class="!text-white">Personal Brand</strong></td><td>.com, .me, .online</td></tr>
                            <tr><td><strong class="!text-white">Blog</strong></td><td>.com, .net, .online</td></tr>
                            <tr><td><strong class="!text-white">Non-Profit</strong></td><td>.org, .com</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="b-panel !p-6 border-l-4 !border-l-sky-500">
                        <h3 class="text-xl font-bold mb-3 !text-white">Quick answer</h3>
                        <p class="text-sm">If you are unsure which extension to choose, .com is generally the safest starting point for a business targeting a broad audience. For an India-focused website, .in can be a natural alternative. Other extensions can be useful when they better describe your industry, purpose, or brand.</p>
                    </div>
                    <div class="b-panel !p-6 border-l-4 !border-l-indigo-500">
                        <h3 class="text-xl font-bold mb-3 !text-white">A practical tip before registering</h3>
                        <p class="text-sm">Choose an extension that feels natural when someone hears your domain name aloud and that still makes sense as your website grows. A domain should not only fit what you do today, but also leave enough room for where your brand may go next.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 6: Why Register With cloudcarehost -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-black mb-4">Everything You Need to Manage Your Domain in One Place</h2>
                    <p class="text-lg max-w-3xl mx-auto">Registering a domain is only the beginning. You also need a reliable way to manage DNS records, renew your domain, transfer it when needed, and keep your domain settings under control.<br><br>cloudcarehost brings these essential domain tasks together in one account, so you can manage your domains without jumping between different platforms.</p>
                </div>
                
                <div class="b-grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4">
                    @foreach([
                        ['Simple Domain Management', 'fa-sliders-h', 'Manage your registered domains from a central account. Keep track of your domain details and access the settings you need without unnecessary complexity.'],
                        ['Easy DNS Management', 'fa-sitemap', 'Update essential DNS records when you connect your domain to a website, email service, application, or other online platform. Make changes from one place instead of relying on separate DNS tools.'],
                        ['Domain Transfer Support', 'fa-exchange-alt', 'Moving a domain to cloudcarehost should not feel complicated. Get guidance through the transfer process and keep your domain management in the same account.'],
                        ['Domain Renewal Management', 'fa-sync', 'Keep track of your domain\'s renewal requirements and avoid letting an important domain expire unexpectedly. Timely renewal helps you maintain control.'],
                        ['Domain Security Features', 'fa-shield-alt', 'Protect your domain account and registration details with the security controls available through cloudcarehost. Keeping your account secure is important.'],
                        ['Multiple Domain Extensions', 'fa-cubes', 'Choose from a range of domain extensions for different websites, brands, markets, and projects. Register the extension that best matches your website.'],
                        ['Expert Support', 'fa-headset', 'When you need help with domain registration, transfers, DNS settings, or other domain-related tasks, cloudcarehost support is available to guide you.'],
                        ['One Account for Your Online Services', 'fa-server', 'Keep your domains and other cloudcarehost services connected to one account. This gives you a central place to manage your online infrastructure.']
                    ] as $ben)
                    <div class="b-panel flex flex-col justify-center items-center text-center">
                        <i class="fas {{ $ben[1] }} text-3xl !text-sky-400 mb-4"></i>
                        <h3 class="text-lg font-bold !text-slate-200 mb-3">{{ $ben[0] }}</h3>
                        <p class="text-sm mt-auto">{{ $ben[2] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section 7: Pricing -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-lg text-center">
                <h2 class="text-4xl font-black mb-4">Clear Domain Pricing Without Confusion</h2>
                <p class="text-lg max-w-4xl mx-auto mb-12">Domain pricing should be easy to understand before you register. The initial registration price is only one part of the cost, so it is important to check the extension, registration period, renewal price, and any applicable additional charges.<br><br>cloudcarehost keeps domain pricing clear so you can compare your options and make an informed decision before completing your registration.</p>
                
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
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.IN</td><td class="font-bold !text-sky-400">$7.00</td><td>$7.00</td><td>$7.00</td></tr>
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.NET</td><td class="font-bold !text-sky-400">$15.00</td><td>$15.00</td><td>$15.00</td></tr>
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.ORG</td><td class="font-bold !text-sky-400">$16.00</td><td>$16.00</td><td>$16.00</td></tr>
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.IO</td><td class="font-bold !text-sky-400">$39.00</td><td>$39.00</td><td>$39.00</td></tr>
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.CO</td><td class="font-bold !text-sky-400">$29.00</td><td>$29.00</td><td>$29.00</td></tr>
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.SHOP</td><td class="font-bold !text-sky-400">$2.00</td><td>$35.00</td><td>$35.00</td></tr>
                                <tr><td class="!text-left font-black text-xl uppercase !text-white">.ONLINE</td><td class="font-bold !text-sky-400">$2.00</td><td>$35.00</td><td>$35.00</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-8 text-left b-panel !p-6 border-l-4 !border-l-sky-500">
                    <h3 class="text-xl font-bold mb-3 !text-white">What should you check before buying a domain?</h3>
                    <p class="text-sm">Look beyond the first-year registration price. Compare the renewal cost, transfer terms, registration period, included services, and any additional fees. A domain with a low introductory price is not necessarily the cheapest option over several years.</p>
                </div>
            </div>
        </section>

        <!-- Section 8: How to Register -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-black mb-4">How to Register a Domain Name with cloudcarehost</h2>
                    <p class="text-lg max-w-3xl mx-auto">Registering a domain with cloudcarehost takes just a few straightforward steps. Search for your preferred name, select an available extension, provide your registration details, and manage the domain from your account.</p>
                </div>
                
                <div class="grid md:grid-cols-4 gap-8 relative items-start">
                    <div class="hidden md:block absolute top-[15%] left-0 right-0 h-1 bg-white/5 -z-10"></div>
                    @foreach([
                        ['01', 'Step 1: Search for Your Domain', 'Start by entering your preferred domain name into the cloudcarehost domain search tool. The system will check whether the name is available and show suitable options if your first choice has already been registered.'],
                        ['02', 'Step 2: Choose an Available Extension', 'Select the domain extension that fits your website, such as .com, .in, .net, .org, .shop, or another available option. Compare the available choices and select the one that best matches your brand, audience, or website purpose.'],
                        ['03', 'Step 3: Complete Your Registration', 'Add the required registration information, review the selected domain and applicable charges, then complete your payment. Make sure your contact details are accurate, as they may be used for important domain-related notifications.'],
                        ['04', 'Step 4: Manage Your Domain', 'Once your registration is complete, access your domain through your cloudcarehost account. From there, you can manage relevant domain settings, DNS records, renewals, transfers, and other available controls.']
                    ] as $step)
                    <div class="text-center px-4 h-full">
                        <div class="w-16 h-16 shrink-0 rounded-full bg-slate-800 border border-[#0EA5E9] mx-auto flex items-center justify-center font-black text-2xl !text-white mb-6">{{ $step[0] }}</div>
                        <h3 class="font-bold text-lg leading-tight !text-slate-200 mb-3">{{ $step[1] }}</h3>
                        <p class="text-sm text-slate-400">{{ $step[2] }}</p>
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
                        <h2 class="text-3xl md:text-5xl font-black mb-4">Get Your Domain Free with Our Hosting Plan</h2>
                        <p class="text-xl max-w-2xl">One hosting plan. One domain. One place to manage them.</p>
                    </div>
                    <a href="{{ route('hosting.shared') }}" class="search-btn !static px-8 py-4 inline-block whitespace-nowrap">Explore Hosting Plans</a>
                </div>
            </div>
        </section>

        <!-- Section 10: Domain Transfer -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl font-black mb-6">Transfer Your Domain to cloudcarehost</h2>
                    <p class="text-lg mb-8">Already have a domain registered with another provider? You can transfer it to cloudcarehost and bring your domain management and other online services together under one account.<br><br>A domain transfer moves the domain's registration management from your current registrar to cloudcarehost. Your website and email do not automatically need to change just because you transfer the domain.</p>
                </div>
                <div>
                    <h3 class="text-2xl font-bold mb-8 text-sky-400 !text-sky-400">How Domain Transfer Works</h3>
                    <div class="flex flex-col gap-6">
                        <div class="timeline-node">
                            <div class="node-circle !w-10 !h-10 border-none bg-sky-500/20 text-sm">1</div>
                            <div>
                                <h4 class="font-bold text-white mb-1">Unlock Your Existing Domain</h4>
                                <p class="text-sm">Log in to your current registrar and check that your domain is unlocked and eligible for transfer.</p>
                            </div>
                        </div>
                        <div class="timeline-node">
                            <div class="node-circle !w-10 !h-10 border-none bg-sky-500/20 text-sm">2</div>
                            <div>
                                <h4 class="font-bold text-white mb-1">Get the Authorization or EPP Code</h4>
                                <p class="text-sm">Request the domain's authorization code, also known as an EPP code or transfer code, from your existing registrar. This code is used to verify that you have permission to transfer the domain.</p>
                            </div>
                        </div>
                        <div class="timeline-node">
                            <div class="node-circle !w-10 !h-10 border-none bg-sky-500/20 text-sm">3</div>
                            <div>
                                <h4 class="font-bold text-white mb-1">Start the Transfer Request</h4>
                                <p class="text-sm">Enter your domain and authorization code in the cloudcarehost transfer process, then provide the required registration information.</p>
                            </div>
                        </div>
                        <div class="timeline-node">
                            <div class="node-circle !w-10 !h-10 border-none bg-sky-500/20 text-sm">4</div>
                            <div>
                                <h4 class="font-bold text-white mb-1">Complete Required Approvals</h4>
                                <p class="text-sm">Depending on the domain extension and registrar, you may need to confirm the transfer through an email or another approval step. Follow the instructions provided during the process.</p>
                            </div>
                        </div>
                        <div class="timeline-node">
                            <div class="node-circle !w-10 !h-10 border-none bg-sky-500/20 text-sm">5</div>
                            <div>
                                <h4 class="font-bold text-white mb-1">Manage Your Domain from cloudcarehost</h4>
                                <p class="text-sm">After the transfer is completed, your domain will be available through your cloudcarehost account, where you can manage its applicable settings and services.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 11 & 12: Management & Security -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl grid lg:grid-cols-2 gap-12">
                
                <!-- 11 -->
                <div>
                    <h2 class="text-4xl font-black mb-4">Manage Your Domain with Confidence</h2>
                    <p class="mb-8">Your domain needs occasional attention after registration. Whether you're connecting a new website, changing DNS settings, updating nameservers, or preparing for renewal, cloudcarehost gives you access to the controls you need from your account.</p>
                    
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach([
                            ['DNS Records', 'Manage the DNS records used to connect your domain with websites, email platforms, verification services, and other online applications.'],
                            ['Nameserver Management', 'Update your domain\'s nameservers when you need to point it toward a different hosting or DNS provider.'],
                            ['Domain Renewal', 'Keep track of your domain\'s registration period and renewal requirements so an important domain does not lapse unexpectedly.'],
                            ['Domain Transfer', 'Move eligible domains between registrars when you want to consolidate your services or change where your domain is managed.'],
                            ['Registration Management', 'Keep your domain registration information organized and accessible through your cloudcarehost account.'],
                            ['Domain Settings', 'Access the available controls for your domain and make changes when your website, hosting setup, or online services require them.']
                        ] as $mgmt)
                        <div class="bg-white/5 border border-white/5 rounded-xl p-5">
                            <h3 class="font-bold text-white mb-2 flex items-center gap-2"><i class="fas fa-check text-sky-400 !text-sky-400 text-sm mt-1"></i> {{ $mgmt[0] }}</h3>
                            <p class="text-xs text-slate-400">{{ $mgmt[1] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- 12 -->
                <div>
                    <h2 class="text-4xl font-black mb-4">Protect Your Domain and Your Online Identity</h2>
                    <p class="mb-8">Your domain is an important part of your online identity. Losing control of it can affect your website, business email, brand presence, and customer access. Good domain security starts with keeping your account information accurate and controlling who can make changes to the domain.</p>
                    
                    <ul class="space-y-6 list-none p-0 relative border-l-2 border-slate-700 ml-4 pl-8">
                        <li class="relative before:absolute before:-left-10 before:top-2 before:w-4 before:h-4 before:bg-sky-500 before:rounded-full">
                            <strong class="block text-xl mb-2 !text-white">Domain Ownership</strong>
                            <span class="text-sm block">Use accurate registration details and keep your account information up to date. This helps establish control of the domain and makes important registrar communications easier to receive.</span>
                        </li>
                        <li class="relative before:absolute before:-left-10 before:top-2 before:w-4 before:h-4 before:bg-sky-500 before:rounded-full">
                            <strong class="block text-xl mb-2 !text-white">Account Security</strong>
                            <span class="text-sm block">Protect the account used to manage your domain with a strong, unique password and any additional security controls available through your cloudcarehost account.</span>
                        </li>
                        <li class="relative before:absolute before:-left-10 before:top-2 before:w-4 before:h-4 before:bg-sky-500 before:rounded-full">
                            <strong class="block text-xl mb-2 !text-white">Domain Renewal</strong>
                            <span class="text-sm block">Keep an eye on expiration dates and renewal requirements. An expired domain can eventually become available for registration by someone else, depending on the extension and its applicable redemption or grace periods.</span>
                        </li>
                        <li class="relative before:absolute before:-left-10 before:top-2 before:w-4 before:h-4 before:bg-sky-500 before:rounded-full">
                            <strong class="block text-xl mb-2 !text-white">Unauthorized Transfers</strong>
                            <span class="text-sm block">Protect your domain from unwanted changes by securing your registrar account and using the transfer protection controls available for your domain. Never share your authorization or EPP code with an untrusted party.</span>
                        </li>
                    </ul>
                </div>

            </div>
        </section>

        <!-- Section 13: Cross Sell -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl text-center">
                <h2 class="text-4xl font-black mb-4">Your Domain Is Only the Beginning</h2>
                <p class="text-lg max-w-4xl mx-auto mb-12">A domain gives people an address to find you online, but it needs a website or online service behind it. Once your domain is registered, you can connect it to hosting, build a website, launch an online store, or create a digital project around your brand.</p>
                
                <div class="grid md:grid-cols-4 gap-4">
                    <div class="p-8 border-y-4 border-sky-500 bg-slate-800/30 flex flex-col items-center">
                        <i class="fas fa-server text-sky-400 text-3xl mb-4"></i>
                        <h3 class="text-xl font-bold mb-3 !text-white">Connect Your Domain to Web Hosting</h3>
                        <p class="text-sm">Pair your domain with web hosting to put your website online. Your domain acts as the address visitors enter in their browser, while hosting provides the server resources where your website files, databases, and applications run.</p>
                    </div>
                    <div class="p-8 border-y-4 border-purple-500 bg-slate-800/30 flex flex-col items-center">
                        <i class="fab fa-wordpress text-purple-400 text-3xl mb-4"></i>
                        <h3 class="text-xl font-bold mb-3 !text-white">Build a WordPress Website</h3>
                        <p class="text-sm">Create a website, blog, portfolio, or business site with WordPress and connect it to your registered domain. WordPress gives you a flexible platform for publishing content and managing your website without having to build everything from scratch.</p>
                    </div>
                    <div class="p-8 border-y-4 border-emerald-500 bg-slate-800/30 flex flex-col items-center">
                        <i class="fas fa-magic text-emerald-400 text-3xl mb-4"></i>
                        <h3 class="text-xl font-bold mb-3 !text-white">Create Your Website with AI</h3>
                        <p class="text-sm">Want to get online faster? Use AI-powered website tools to help create your website structure, content, and design. Once your site is ready, connect it to your domain and publish it online.</p>
                    </div>
                    <div class="p-8 border-y-4 border-orange-500 bg-slate-800/30 flex flex-col items-center">
                        <i class="fas fa-chart-line text-orange-400 text-3xl mb-4"></i>
                        <h3 class="text-xl font-bold mb-3 !text-white">Scale Your Online Project</h3>
                        <p class="text-sm">As your website grows, your requirements may change. You may need additional resources, stronger hosting, more storage, or a setup designed for higher traffic. Starting with the right domain and hosting gives you a foundation that can grow alongside your project.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 14: Guide -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-lg">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-black mb-4">How to Choose the Right Domain Name</h2>
                    <p class="text-lg max-w-3xl mx-auto">Your domain name will become part of your brand, so choosing one deserves more thought than simply finding an available name. Aim for something that is easy to remember, simple to communicate, and relevant to what you plan to build.</p>
                </div>
                
                <div class="grid md:grid-cols-2 gap-8">
                    @foreach([
                        ['sky-500', 'Keep Your Domain Name Short and Memorable', 'Shorter domains are generally easier to type, remember, and share. Avoid unnecessarily long names or complicated combinations that visitors may struggle to recall.'],
                        ['indigo-500', 'Choose a Domain Name That Matches Your Brand', 'Whenever possible, choose a domain that reflects your business or brand name. A consistent name across your website and other online channels can make your brand easier for people to recognize.'],
                        ['purple-500', 'Avoid Unnecessary Numbers and Hyphens', 'Numbers and hyphens can make a domain harder to communicate verbally and easier to mistype. If they are not an important part of your brand name, a simpler version is usually easier for visitors to use.'],
                        ['pink-500', 'Choose an Extension Based on Your Audience', 'Think about who you are trying to reach. A .com can work well for businesses with a broad audience, while .in may make sense for a website focused primarily on India. Other extensions can be useful when they closely match your website\'s purpose or industry.'],
                        ['rose-500', 'Check Domain Availability Before Building Your Brand', 'Before printing marketing materials, creating social profiles, or investing heavily in a brand name, check whether the matching domain is available. Securing the domain early can help you avoid building around a name that you cannot use online.'],
                        ['orange-500', 'Consider Registering Important Domain Variations', 'If a particular domain is important to your business, consider securing relevant variations or extensions when practical. This can help protect your brand name and reduce the chance of visitors reaching an unrelated website because of a different domain variation.']
                    ] as $guide)
                    <div class="b-panel !p-6 border-l-4 !border-l-{{ $guide[0] }}">
                        <h3 class="text-lg font-bold !text-slate-200 mb-2">{{ $guide[1] }}</h3>
                        <p class="text-sm">{{ $guide[2] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section 15: Vs Table -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-lg">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-black mb-4">What Is the Difference Between a Domain Name and Web Hosting?</h2>
                    <p class="text-lg text-slate-300">A domain name is your website's address, while web hosting is the server infrastructure that stores and delivers your website's files. You typically need both to make a traditional website accessible through its own domain.</p>
                </div>
                <div class="b-panel !p-0 overflow-x-auto mb-10">
                    <table class="dark-table">
                        <thead><tr><th class="w-1/2">Domain Name</th><th class="w-1/2">Web Hosting</th></tr></thead>
                        <tbody>
                            <tr><td><strong class="!text-white">Your website's address</strong></td><td>The infrastructure that stores your website</td></tr>
                            <tr><td><strong class="!text-white">Example: yourbrand.com</strong></td><td>The server where your website runs</td></tr>
                            <tr><td><strong class="!text-white">Helps visitors find your website</strong></td><td>Delivers your website's files and content to visitors</td></tr>
                            <tr><td><strong class="!text-white">Registered through a domain registrar</strong></td><td>Purchased from a web hosting provider</td></tr>
                            <tr><td><strong class="!text-white">Identifies where your website can be found</strong></td><td>Provides the resources needed to run the website</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="b-panel !p-8 bg-sky-900/20 mb-8 border border-sky-500/30">
                    <h3 class="text-xl font-bold !text-sky-300 mb-2">In simple terms</h3>
                    <p class="text-slate-300">Think of your domain as your street address and web hosting as the building at that address. The domain tells people where to go, while hosting provides the place where your website actually exists.<br><br>If you already have a domain, you can connect it to compatible hosting and start building your website without registering a new domain.</p>
                </div>
                <div class="text-center">
                    <a href="{{ route('hosting.shared') }}" class="search-btn !static px-8 py-4 inline-block">Explore Hosting Plans</a>
                </div>
            </div>
        </section>

        <!-- Section 16 Use Cases Full Width -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-black mb-4">Domains for Every Online Project</h2>
                    <p class="text-lg max-w-4xl mx-auto">A domain can serve very different purposes depending on what you are building. You might need one for a local business, an online store, a new startup, a personal portfolio, or an agency managing websites for clients.<br><br>The best domain choice depends on your project, audience, and plans for growth. Here are some practical examples to help you choose.</p>
                </div>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach([
                        ['Domain for a Business Website', 'If you are taking a local business online, your domain should ideally be easy for customers to remember and closely connected to your business name.', '.com or .in', 'Domain Registration + Web Hosting', 'For an India-focused business, a .in domain can be a natural choice. If you serve customers across different countries, .com gives you a broader option.'],
                        ['Domain for an Online Store', 'An ecommerce website needs a domain that customers can easily remember and type when returning to your store.', '.shop, .com, or .online', 'Domain Registration & Ecommerce Hosting', 'A .shop domain can immediately communicate that the website is built for shopping, while .com remains a versatile choice if you want the domain to work as part of a broader brand.'],
                        ['Domain for a Personal Website', 'A personal website can bring your portfolio, experience, projects, and professional identity together under one address.', '.com or .online', 'Domain Registration + Web Hosting', 'Using your name as the domain can be especially useful for freelancers, consultants, designers, developers, photographers, and professionals who want to build recognition around their own identity.'],
                        ['Domain for a Startup', 'A startup needs a domain that can grow with the company rather than locking the brand into a narrow product or service.', '.com, .io, or .co', 'Domain Registration + VPS or Cloud Hosting', 'A .com can provide a familiar choice for a broad market, while .io and .co are also commonly considered by technology-focused startups when the preferred .com is unavailable.'],
                        ['Domain for a Blog', 'For a blog, choose a name that is easy to remember and broad enough to accommodate future topics. Avoid making the domain so specific that you outgrow it after a year or two.', '.com, .net, or .online', 'Domain Registration + WordPress Hosting', 'Whether you are publishing tutorials, industry insights, travel stories, reviews, or your own expertise, a clear domain gives your content a consistent home.'],
                        ['Domain for an Agency', 'Agencies often need a professional domain for their own website and may also manage domains for clients. A memorable agency domain can make it easier for prospects to find your services and contact your team.', '.com, .co, or .net', 'Domain Registration & Reseller Hosting', 'If your agency manages websites for multiple clients, combining domain management with reseller hosting can also give you a more organized way to handle your growing client portfolio.']
                    ] as $uc)
                    <div class="b-panel bg-white/5 flex flex-col h-full">
                        <h3 class="text-xl font-bold !text-white mb-3">{{ $uc[0] }}</h3>
                        <p class="text-sm mb-4">{{ $uc[1] }}</p>
                        <div class="bg-black/30 p-4 rounded-xl border border-white/5 mb-4 space-y-3">
                            <div class="flex justify-between items-start text-sm gap-4"><span class="text-slate-400 whitespace-nowrap mt-0.5">Extension:</span> <span class="text-sky-400 font-bold text-right leading-tight">{{ $uc[2] }}</span></div>
                            <div class="flex justify-between items-start text-sm gap-4"><span class="text-slate-400 whitespace-nowrap mt-0.5">Solution:</span> <span class="text-white text-right leading-tight">{{ $uc[3] }}</span></div>
                        </div>
                        <p class="text-xs text-slate-400 mt-auto">{{ $uc[4] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section 17 Why Choose -->
        <section class="s-padding">
            <div class="container mx-auto px-4 max-w-screen-xl">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-black mb-4">Why Choose cloudcarehost for Your Domain and Online Services?</h2>
                    <p class="text-lg max-w-4xl mx-auto">A domain registrar should make the entire ownership process understandable, from registration and payment to renewal and management. cloudcarehost brings domain services together with hosting and website solutions, giving you a single place to manage the essentials behind your online presence.</p>
                </div>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach([
                        ['Customer Support Availability', 'When you need help with a domain, hosting setup, DNS configuration, or another service, having access to a support team can save time and prevent small technical issues from becoming bigger problems.'],
                        ['Secure Payment Methods', 'Complete your domain or hosting purchase through the payment methods provided by cloudcarehost, with the transaction handled through established payment infrastructure.'],
                        ['Clear Registration & Renewal Information', 'Know what you are registering and what happens when the registration period ends. Clear information about registration, renewal, and applicable pricing helps you make decisions without relying on assumptions.'],
                        ['Simple Domain Management', 'Manage your domain-related settings from your cloudcarehost account. This gives you a central place to handle your domains instead of having to keep track of different platforms for different services.'],
                        ['Hosting & Website Solutions', 'A domain is only one part of a working website. cloudcarehost also provides hosting and website solutions, allowing you to keep your domain and the infrastructure behind your website within the same service ecosystem.'],
                        ['Expert Assistance', 'Domains can involve details such as DNS records, nameservers, transfers, and renewals that are unfamiliar to first-time website owners. When you run into something you are unsure about, cloudcarehost support can help you understand the next step.']
                    ] as $tag)
                    <div class="b-panel !p-6 flex flex-col items-start border-t-2 border-t-sky-500/50">
                        <i class="fas fa-check-circle text-sky-400 !text-sky-400 text-xl mb-3"></i>
                        <h3 class="font-bold text-white mb-2">{{ $tag[0] }}</h3>
                        <p class="text-sm mt-auto">{{ $tag[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section 18: Testimonials -->
        <section class="s-padding">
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
            <div class="container mx-auto px-4 max-w-screen-lg">
                <h2 class="text-4xl font-black mb-12 text-center">Frequently Asked Questions</h2>
                <div class="space-y-4 max-w-4xl mx-auto">
                    @foreach([
                        ['What is a domain name?', 'A domain name is the unique web address people use to visit your website, such as yourbrand.com. It points visitors to the online service or website connected to that domain.'],
                        ['How do I register a domain name?', 'Search for your preferred domain name, check its availability, choose an available extension, provide the required registration details, and complete the payment. Once the registration is completed, you can manage the domain through your registrar account.'],
                        ['Can I buy a domain without web hosting?', 'Yes. A domain and web hosting are separate services, so you can register a domain without purchasing hosting at the same time. You can connect the domain to a hosting service later when you are ready to launch your website.'],
                        ['How long can I register a domain for?', 'The registration period depends on the domain extension and its registry rules. Many common domain extensions can be registered for periods of one year or more, subject to the applicable extension requirements.'],
                        ['What happens when my domain expires?', 'When a domain expires, it may stop working, which can affect your website and email services connected to it. Depending on the extension and registrar, there may be a grace or redemption period during which you can renew it. If it is not renewed within the applicable period, the domain can eventually become available for someone else to register.'],
                        ['Can I transfer my domain to cloudcarehost?', 'Yes, eligible domains can be transferred to cloudcarehost. You generally need to unlock the domain with your current registrar, obtain its authorization or EPP code, and submit the transfer request. Some domains may have additional transfer requirements.'],
                        ['Do I need a .com domain?', 'No. .com is not required for a website. It is a widely recognized choice, but extensions such as .in, .net, .org, .io, .co, .shop, and .online may be more appropriate depending on your audience, organization, industry, or website purpose.'],
                        ['What is the difference between a domain name and a website?', 'A domain name is the address people use to reach your website, while a website is the collection of pages, files, content, and functionality visitors access through that address. Web hosting provides the server infrastructure that makes the website available online.'],
                        ['Can I connect my domain to WordPress?', 'Yes. You can connect a registered domain to a WordPress website by configuring the domain\'s DNS records or nameservers to point to the hosting environment where WordPress is installed. Once the connection and DNS changes are in place, your WordPress website can be accessed through your domain.']
                    ] as $faq)
                    <div class="faq-item b-panel !p-6 border-l-4 !border-l-sky-500 hover:!border-l-sky-400">
                        <button type="button" class="w-full text-left font-bold text-white flex justify-between items-center text-lg" onclick="let b=this.nextElementSibling; let icon=this.querySelector('i'); if(b.classList.contains('hidden')){ b.classList.remove('hidden'); icon.style.transform='rotate(180deg)'; } else { b.classList.add('hidden'); icon.style.transform='rotate(0deg)'; }">
                            <span>{{ $faq[0] }}</span> 
                            <i class="fas fa-chevron-down text-sky-400 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-body hidden text-slate-300 text-sm pt-4">{{ $faq[1] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

    </div>

    <!-- Domain Search JS -->
    <script>
        let activeDomainSearch = null;
        let activeSuggestionTimer = null;
        let domainSearchVersion = 0;
        let lastDomainSubmission = { value: '', time: 0 };
        const whmcsCartUrl = @json(config('domains.whmcs.cart_url'));

        function whmcsDomainOrderUrl(domain) {
            const url = new URL(whmcsCartUrl);
            url.searchParams.set('a', 'add');
            url.searchParams.set('domain', 'register');
            url.searchParams.set('query', domain);

            return url.toString();
        }

        function suggestionSkeletons(count = 4) {
            return Array.from({ length: count }, () => `
                <div class="domain-suggestion-skeleton flex items-center justify-between p-4 rounded-xl bg-white/5 border border-white/5 animate-pulse" aria-hidden="true">
                    <div class="flex items-center gap-3 w-1/2">
                        <span class="w-5 h-5 rounded-full bg-slate-700"></span>
                        <span class="h-4 w-40 max-w-full rounded-full bg-slate-700"></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="h-4 w-14 rounded-full bg-slate-700"></span>
                        <span class="h-9 w-24 rounded-lg bg-slate-700"></span>
                    </div>
                </div>
            `).join('');
        }

        function stopSuggestionPolling() {
            if (activeSuggestionTimer !== null) {
                clearTimeout(activeSuggestionTimer);
                activeSuggestionTimer = null;
            }
        }

        document.getElementById('domainSearchForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('searchSubmitBtn');
            const btnText = btn.querySelector('.btn-text');
            const loader = btn.querySelector('.loader-icon');
            const resultsContainer = document.getElementById('domainResultsContainer');
            const mainResult = document.getElementById('mainResult');
            const suggestionsList = document.getElementById('suggestionsList');
            const input = document.getElementById('domainInput').value.trim();
            const csrf = document.querySelector('input[name="_token"]').value;
            const now = Date.now();

            if (lastDomainSubmission.value === input && now - lastDomainSubmission.time < 750) return;
            lastDomainSubmission = { value: input, time: now };

            domainSearchVersion += 1;
            const searchVersion = domainSearchVersion;
            stopSuggestionPolling();
            activeDomainSearch?.abort();
            activeDomainSearch = new AbortController();

            btn.disabled = true;
            btnText.classList.add('hidden');
            loader.classList.remove('hidden');
            resultsContainer.classList.add('hidden');
            mainResult.innerHTML = '';
            suggestionsList.innerHTML = suggestionSkeletons();

            try {
                const res = await fetch("{{ route('domain.search') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ domain: input }),
                    signal: activeDomainSearch.signal
                });
                const data = await res.json();

                if (searchVersion !== domainSearchVersion) return;
                
                if (!res.ok || !data.ok) {
                    alert(data.message || 'Error occurred');
                    suggestionsList.innerHTML = '';
                    return;
                }

                resultsContainer.classList.remove('hidden');
                const isAvail = data.searched.status === 'available';
                const statusColor = isAvail ? 'text-emerald-400' : 'text-red-400';
                const statusIcon = isAvail ? 'fa-check-circle' : 'fa-times-circle';
                const statusText = data.searched.status === 'unknown'
                    ? 'Temporarily unavailable'
                    : (isAvail ? 'Available!' : 'Taken');
                
                let priceHtml = '';
                let actionBtn = '';
                
                if (isAvail) {
                    const price = data.searched.price ? `$${data.searched.price}` : '';
                    if (price) {
                        priceHtml = `<span class="text-2xl font-bold text-white">${price}<span class="text-xs text-slate-400 font-normal">/yr</span></span>`;
                    }
                    actionBtn = `<a href="${whmcsDomainOrderUrl(data.searched.domain)}" class="bg-gradient-to-r from-emerald-500 to-emerald-400 hover:from-emerald-400 hover:to-emerald-300 text-emerald-950 shadow-lg shadow-emerald-500/20 font-black py-3 px-8 rounded-xl transition-all whitespace-nowrap">Add to Cart</a>`;
                } else {
                    actionBtn = `<button type="button" disabled class="bg-slate-800 text-slate-500 border border-slate-700 font-bold py-3 px-8 rounded-xl cursor-not-allowed whitespace-nowrap">${data.searched.status === 'unknown' ? 'Try again' : 'Unavailable'}</button>`;
                }

                mainResult.innerHTML = `
                    <div class="flex items-center gap-4 w-full md:w-auto overflow-hidden">
                        <i class="fas ${statusIcon} ${statusColor} text-3xl shrink-0"></i>
                        <div class="truncate">
                            <div class="text-xl md:text-2xl font-black text-white truncate px-1">${data.searched.domain}</div>
                            <div class="text-sm ${statusColor} font-bold">${statusText}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 md:gap-6 mt-4 md:mt-0 w-full md:w-auto justify-between md:justify-end">
                        ${priceHtml}
                        ${actionBtn}
                    </div>
                `;

                if (data.suggestion_token) {
                    const skeletonCount = Math.min(Math.max(Number(data.suggestions_expected) || 1, 1), 4);
                    suggestionsList.innerHTML = suggestionSkeletons(skeletonCount);
                    pollSuggestionStatus(data.suggestion_token, csrf, searchVersion, Date.now());
                } else {
                    suggestionsList.innerHTML = '<div class="px-2 text-slate-400">No suggestions available.</div>';
                }

            } catch (err) {
                if (err.name === 'AbortError') return;
                console.error(err);
                alert('Connection error while searching.');
                suggestionsList.innerHTML = '';
            } finally {
                if (searchVersion !== domainSearchVersion) return;
                btn.disabled = false;
                btnText.classList.remove('hidden');
                loader.classList.add('hidden');
            }
        });

        function renderAvailableSuggestion(suggestion) {
            if (suggestion.status !== 'available') return false;

            const price = suggestion.price ? `$${suggestion.price}` : '';
            const orderUrl = whmcsDomainOrderUrl(suggestion.domain);
            const html = `
                <div class="domain-suggestion-result flex flex-col sm:flex-row items-start sm:items-center justify-between p-4 rounded-xl bg-white/5 border border-white/5 hover:border-sky-500/50 hover:bg-sky-900/10 transition-all gap-4">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-emerald-400" aria-hidden="true"></i>
                        <span class="text-lg font-bold text-slate-200 truncate">${suggestion.domain}</span>
                    </div>
                    <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-end">
                        <span class="font-bold text-emerald-400 text-lg">${price}</span>
                        <a href="${orderUrl}" class="text-[#0EA5E9] border border-[#0EA5E9] font-bold hover:bg-[#0EA5E9] hover:text-white px-5 py-2 rounded-lg transition-all w-full sm:w-auto text-center">Select</a>
                    </div>
                </div>
            `;

            const firstSkeleton = document.querySelector('#suggestionsList .domain-suggestion-skeleton');
            if (firstSkeleton) {
                firstSkeleton.insertAdjacentHTML('beforebegin', html);
            } else {
                document.getElementById('suggestionsList').insertAdjacentHTML('beforeend', html);
            }

            return true;
        }

        function finishSuggestionLoading(message = '') {
            const suggestionsList = document.getElementById('suggestionsList');
            suggestionsList.querySelectorAll('.domain-suggestion-skeleton').forEach(item => item.remove());

            if (!suggestionsList.querySelector('.domain-suggestion-result')) {
                suggestionsList.innerHTML = `<div class="px-2 py-3 text-slate-400">${message || 'No available alternative domains were found.'}</div>`;
            }
        }

        async function pollSuggestionStatus(token, csrf, searchVersion, startedAt) {
            if (searchVersion !== domainSearchVersion) return;

            if (Date.now() - startedAt >= 17000) {
                finishSuggestionLoading('Alternative domains are taking longer than expected. Please try again.');
                return;
            }

            try {
                const res = await fetch("{{ route('domain.suggestions.status') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ token: token }),
                    signal: activeDomainSearch?.signal
                });
                const data = await res.json();

                if (searchVersion !== domainSearchVersion) return;
                if (!res.ok || !data.ok) {
                    finishSuggestionLoading('Alternative domains are temporarily unavailable.');
                    return;
                }

                const results = Array.isArray(data.results) ? data.results : [];
                results.forEach(result => {
                    document.querySelector('#suggestionsList .domain-suggestion-skeleton')?.remove();
                    if (result?.suggestion) renderAvailableSuggestion(result.suggestion);
                });

                if (data.done) {
                    finishSuggestionLoading();
                    return;
                }

                if (!document.querySelector('#suggestionsList .domain-suggestion-skeleton')) {
                    document.getElementById('suggestionsList').insertAdjacentHTML('beforeend', suggestionSkeletons(1));
                }

                activeSuggestionTimer = setTimeout(
                    () => pollSuggestionStatus(token, csrf, searchVersion, startedAt),
                    results.length > 0 ? 750 : 1250
                );
            } catch(e) {
                if (e.name === 'AbortError') return;
                console.error('Error fetching suggestion', e);
                finishSuggestionLoading('Alternative domains are temporarily unavailable.');
            }
        }
    </script>
</x-hosting-layout>
