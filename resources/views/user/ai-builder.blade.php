<x-user-layout>
    <!-- Custom CSS for Premium Claymorphism/Neumorphism -->
    <style>
        .ai-theme-bg {
            background-color: #f3f6fa;
        }

        .clay-card {
            background: #f3f6fa;
            border-radius: 36px;
            box-shadow:
                20px 20px 40px rgba(163, 177, 198, 0.4),
                -20px -20px 40px rgba(255, 255, 255, 0.8),
                inset 6px 6px 15px rgba(255, 255, 255, 0.7),
                inset -6px -6px 15px rgba(163, 177, 198, 0.1);
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.6);
        }

        .clay-btn {
            background: #0EA5E9;
            color: #fff;
            border-radius: 9999px;
            box-shadow:
                8px 8px 16px rgba(14, 165, 233, 0.3),
                -8px -8px 16px rgba(255, 255, 255, 0.8),
                inset 4px 4px 8px rgba(255, 255, 255, 0.2),
                inset -4px -4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            font-weight: 700;
        }

        .clay-btn:hover {
            transform: translateY(-2px);
            box-shadow:
                10px 10px 20px rgba(14, 165, 233, 0.4),
                -10px -10px 20px rgba(255, 255, 255, 0.9),
                inset 4px 4px 8px rgba(255, 255, 255, 0.3),
                inset -4px -4px 8px rgba(0, 0, 0, 0.1);
        }

        .clay-pill {
            background: #f3f6fa;
            border-radius: 9999px;
            box-shadow:
                inset 6px 6px 12px rgba(163, 177, 198, 0.3),
                inset -6px -6px 12px rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .clay-icon-wrap {
            background: #f3f6fa;
            border-radius: 20px;
            box-shadow:
                8px 8px 16px rgba(163, 177, 198, 0.4),
                -8px -8px 16px rgba(255, 255, 255, 0.8);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 72px;
            height: 72px;
            font-size: 28px;
            color: #0EA5E9;
        }

        .gradient-text {
            background: linear-gradient(135deg, #0EA5E9 0%, #0369a1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .floating-blob {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(5deg);
            }

            100% {
                transform: translateY(0px) rotate(0deg);
            }
        }
    </style>

    <div class="ai-theme-bg overflow-hidden pt-6 md:pt-8 text-gray-800 font-sans">

        <!-- 1. HERO SECTION -->
        <section class="relative pt-6 pb-16 md:pt-10 md:pb-24 px-4 z-10">
            <div
                class="absolute top-0 right-0 w-[600px] h-[600px] bg-[#0EA5E9]/10 rounded-full blur-[100px] -z-10 translate-x-1/3 -translate-y-1/4">
            </div>
            <div
                class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-500/10 rounded-full blur-[100px] -z-10 -translate-x-1/2 translate-y-1/3">
            </div>

            <div class="max-w-6xl mx-auto text-center relative">
                <span
                    class="clay-pill px-6 py-2 text-[#0EA5E9] font-bold text-sm uppercase tracking-widest mb-6 inline-block">The
                    Future of Web Design</span>

                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-[1.15] tracking-tight">
                    AI Website Builder <br class="hidden md:block" />
                    <span class="gradient-text">- Create a Website with AI</span>
                </h1>

                <p class="text-xl md:text-2xl text-gray-600 mb-12 max-w-3xl mx-auto leading-relaxed">
                    Build a professional website in minutes with cloudcarehost’s AI Website Builder. Describe your idea,
                    let AI create the layout and content, then customize your site without coding or design skills.
                </p>

                <div class="flex justify-center items-center">
                    <a href="#plans" class="clay-btn px-10 py-5 text-lg flex items-center gap-3">
                        Build Your Website with AI <i class="fas fa-magic"></i>
                    </a>
                </div>
            </div>

            <!-- Hero Mockup Abstract -->
            <div class="max-w-5xl mx-auto mt-20 relative">
                <div
                    class="clay-card aspect-[16/9] w-full flex items-center justify-center p-8 relative overflow-hidden group">
                    <x-site-image media-key="ai-website-builder.hero.primary" id="hero"
                        class="rounded-2xl shadow-xl w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700"
                        loading="eager" />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent flex items-center justify-center">
                        <div
                            class="bg-white/90 backdrop-blur-md p-6 rounded-3xl shadow-2xl flex items-center gap-4 animate-bounce">
                            <div
                                class="w-12 h-12 bg-[#0EA5E9] rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-hammer"></i></div>
                            <div>
                                <div class="font-bold text-gray-900">Generating site...</div>
                                <div class="text-sm text-gray-500">Applying final polish (98%)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. TRUST SECTION -->
        <section class="py-12 border-y border-white/40 bg-white/20 backdrop-blur-sm relative z-10">
            <div class="max-w-6xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-3xl text-[#0EA5E9] mb-2"><i class="fas fa-robot"></i></div>
                    <div class="font-bold text-gray-800 mb-2">AI-Powered Website Creation</div>
                    <p class="text-sm text-gray-600">Turn a simple idea into a ready-to-edit website with AI-generated
                        layouts, content, and design elements.</p>
                </div>
                <div>
                    <div class="text-3xl text-[#0EA5E9] mb-2"><i class="fas fa-code-branch"></i></div>
                    <div class="font-bold text-gray-800 mb-2">No Coding Required</div>
                    <p class="text-sm text-gray-600">Create and launch your website without writing code. Just choose
                        what you need and let the builder handle the technical work.</p>
                </div>
                <div>
                    <div class="text-3xl text-[#0EA5E9] mb-2"><i class="fas fa-paint-brush"></i></div>
                    <div class="font-bold text-gray-800 mb-2">Easy Customization</div>
                    <p class="text-sm text-gray-600">Make the website your own with simple editing tools. Update text,
                        images, sections, and styling whenever you want.</p>
                </div>
                <div>
                    <div class="text-3xl text-[#0EA5E9] mb-2"><i class="fas fa-server"></i></div>
                    <div class="font-bold text-gray-800 mb-2">Reliable Hosting</div>
                    <p class="text-sm text-gray-600">Keep your website online with dependable hosting built for smooth
                        performance, security, and consistent availability.</p>
                </div>
            </div>
        </section>

        <!-- 3. PLANS SECTION (Placeholder or standard cards) -->
        <section id="plans" class="py-24 relative z-10">
            <div class="max-w-6xl mx-auto px-4 text-center">
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Choose Your Plan</h2>
                <p class="text-xl text-gray-600 mb-16 max-w-2xl mx-auto">All plans include the AI Website Builder,
                    Secure Hosting, and a free SSL Certificate.</p>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Basic -->
                    <div class="clay-card p-10 flex flex-col" style="border-width: 2px; border-color: #0EA5E9;">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Starter AI</h3>
                        <div class="text-4xl font-black text-[#0EA5E9] mb-6">$4.99<span
                                class="text-xl text-gray-500 font-medium">/mo</span></div>
                        <ul class="text-left space-y-4 mb-8 flex-1">
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Unmetered AI Generation</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> 1 Website Built</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Free SSL Certificate</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> 10GB NVMe Storage</li>
                        </ul>
                        <button class="w-full clay-btn py-4 text-white">Select Plan</button>
                    </div>
                    <!-- Pro -->
                    <div class="clay-card p-10 flex flex-col transform scale-105 relative"
                        style="border-width: 2px; border-color: #0EA5E9;">
                        <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center"><span
                                class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">Most
                                Popular</span></div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Pro AI Engine</h3>
                        <div class="text-4xl font-black text-[#0EA5E9] mb-6">$9.99<span
                                class="text-xl text-gray-500 font-medium">/mo</span></div>
                        <ul class="text-left space-y-4 mb-8 flex-1">
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Unmetered AI Generation</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Up to 5 Websites</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Free SSL & Free Domain</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> 50GB NVMe Storage</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> E-Commerce Features</li>
                        </ul>
                        <button class="w-full clay-btn py-4 text-white">Select Plan</button>
                    </div>
                    <!-- Agency -->
                    <div class="clay-card p-10 flex flex-col" style="border-width: 2px; border-color: #0EA5E9;">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Agency AI</h3>
                        <div class="text-4xl font-black text-[#0EA5E9] mb-6">$19.99<span
                                class="text-xl text-gray-500 font-medium">/mo</span></div>
                        <ul class="text-left space-y-4 mb-8 flex-1">
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Unlimited AI Generation</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Unlimited Websites</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Free SSL & Free Domain</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> 100GB NVMe Storage</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Priority Support</li>
                        </ul>
                        <button class="w-full clay-btn py-4 text-white">Select Plan</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. WHAT IS AI WEBSITE BUILDER & 5. 4 SIMPLE STEPS -->
        <section class="py-24 px-4 relative z-10">
            <div class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-20 items-center">
                <div>
                    <span class="text-[#0EA5E9] font-bold uppercase tracking-widest text-sm mb-3 block">What is
                        it?</span>
                    <h2 class="text-4xl md:text-5xl font-black mb-6 text-gray-900 leading-tight">What Is an AI Website
                        Builder?</h2>
                    <p class="text-xl text-gray-600 mb-10 leading-relaxed">
                        An AI website builder uses artificial intelligence to create a website from a description of
                        your business, project, or idea. It can generate the layout, design, content, images, and pages,
                        giving you a ready-made website you can customize without coding.
                    </p>

                    <h3 class="text-2xl font-bold mb-6 text-gray-900">How AI Simplifies Website Creation</h3>
                    <p class="text-lg text-gray-600 mb-6">AI handles the time-consuming parts of building a website, so
                        you can focus on making it fit your brand and goals.</p>
                    <ul class="space-y-4 text-gray-600 font-medium">
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <div><strong>Website Structure:</strong> Creates a logical layout for your pages, sections,
                                menus, and content.</div>
                        </li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <div><strong>Design:</strong> Generates a professional visual style based on your website
                                type and preferences.</div>
                        </li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <div><strong>Content:</strong> Produces relevant headings, text, calls to action, and other
                                website copy.</div>
                        </li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <div><strong>Images:</strong> Suggests or generates visuals that match your website's
                                content and style.</div>
                        </li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <div><strong>Page Creation:</strong> Builds essential pages such as Home, About, Services,
                                Contact, and more.</div>
                        </li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <div><strong>Customization:</strong> Lets you edit the generated website, change content,
                                adjust design elements, and personalize the final look.</div>
                        </li>
                    </ul>
                </div>

                <div class="relative">
                    <div class="clay-card p-10 relative z-10">
                        <h2 class="text-3xl font-black text-gray-900 mb-10">Create Your Website with AI in Four Simple
                            Steps</h2>

                        <div
                            class="space-y-8 relative before:absolute before:inset-0 before:ml-6 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-300 before:to-transparent">
                            <div
                                class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                <div
                                    class="flex items-center justify-center w-12 h-12 rounded-full border-4 border-white bg-[#0EA5E9] text-white font-bold shrink-0 z-10 shadow-lg">
                                    1</div>
                                <div
                                    class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-[1.5rem] bg-white shadow-sm border border-gray-100 ml-4 md:ml-0 md:mr-8 text-left">
                                    <h3 class="font-bold text-gray-900 mb-1">Describe Your Website</h3>
                                    <p class="text-gray-600 text-sm">Tell the AI about your business, website purpose,
                                        industry, preferred style, and the pages you need.</p>
                                </div>
                            </div>
                            <div
                                class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active text-right">
                                <div
                                    class="flex items-center justify-center w-12 h-12 rounded-full border-4 border-white bg-[#0EA5E9] text-white font-bold shrink-0 z-10 shadow-lg">
                                    2</div>
                                <div
                                    class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-[1.5rem] bg-white shadow-sm border border-gray-100 ml-4 md:ml-8 md:mr-0 text-left">
                                    <h3 class="font-bold text-gray-900 mb-1">Generate Your Website</h3>
                                    <p class="text-gray-600 text-sm">AI turns your input into a website with a suitable
                                        structure, design, content, and relevant visual elements.</p>
                                </div>
                            </div>
                            <div
                                class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                <div
                                    class="flex items-center justify-center w-12 h-12 rounded-full border-4 border-white bg-[#0EA5E9] text-white font-bold shrink-0 z-10 shadow-lg">
                                    3</div>
                                <div
                                    class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-[1.5rem] bg-white shadow-sm border border-gray-100 ml-4 md:ml-0 md:mr-8 text-left">
                                    <h3 class="font-bold text-gray-900 mb-1">Customize Your Website</h3>
                                    <p class="text-gray-600 text-sm">Edit the generated content, images, sections,
                                        colors, and other design elements to match your brand.</p>
                                </div>
                            </div>
                            <div
                                class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active text-right">
                                <div
                                    class="flex items-center justify-center w-12 h-12 rounded-full border-4 border-white bg-[#0EA5E9] text-white font-bold shrink-0 z-10 shadow-lg">
                                    4</div>
                                <div
                                    class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-[1.5rem] bg-white shadow-sm border border-gray-100 ml-4 md:ml-8 md:mr-0 text-left">
                                    <h3 class="font-bold text-gray-900 mb-1">Publish Your Website</h3>
                                    <p class="text-gray-600 text-sm">Review your pages, make the final changes, and
                                        publish your website when everything looks right.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. Features Grid & 7. What Can You Build -->
        <section id="features" class="py-24 relative z-10">
            <div class="max-w-6xl mx-auto px-4">

                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Unmatched AI Capabilities</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">Explore the deep feature set that powers your
                        intelligent website creation.</p>
                </div>

                <!-- Features -->
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-32">
                    @php
                        $features = [
                            ['icon' => 'fa-magic', 'title' => 'AI-Powered Website Generation', 'desc' => 'Describe your idea and let AI build the foundation of your website. It creates the structure, sections, and layout based on your input.'],
                            ['icon' => 'fa-pen-nib', 'title' => 'AI-Generated Website Content', 'desc' => 'Create useful website copy for your pages, services, headings, and calls to action. Refine the generated content to suit your audience and brand.'],
                            ['icon' => 'fa-palette', 'title' => 'AI-Assisted Design', 'desc' => 'Get a polished starting point with AI-assisted layouts, styling, colors, and visual elements. Choose and adjust the design to match your brand.'],
                            ['icon' => 'fa-edit', 'title' => 'AI-Powered Website Editing', 'desc' => 'Make changes with AI assistance instead of rebuilding sections manually. Rewrite content, improve sections, and update your website faster.'],
                            ['icon' => 'fa-sliders-h', 'title' => 'Easy Website Customization', 'desc' => 'Personalize your site by changing text, images, colors, sections, and other design elements. Keep the generated foundation while making it your own.'],
                            ['icon' => 'fa-mobile-alt', 'title' => 'Responsive Website Design', 'desc' => 'Build websites that work smoothly across desktops, tablets, and smartphones. Your content and layout adjust to different screen sizes automatically.'],
                            ['icon' => 'fa-search', 'title' => 'SEO-Friendly Website Controls', 'desc' => 'Manage important on-page SEO elements, including page titles, meta descriptions, headings, and content structure, to give search engines clearer context.'],
                            ['icon' => 'fa-tachometer-alt', 'title' => 'Simple Website Management', 'desc' => 'Keep your website content and pages organized from an easy-to-use interface. Make updates without relying on complicated technical tools.'],
                        ];
                    @endphp
                    @foreach($features as $f)
                        <div
                            class="clay-card p-8 flex flex-col items-center text-center hover:scale-105 transition-transform duration-300">
                            <div class="clay-icon-wrap mb-6">
                                <i class="fas {{ $f['icon'] }}"></i>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-3">{{ $f['title'] }}</h4>
                            <p class="text-sm text-gray-600">{{ $f['desc'] }}</p>
                        </div>
                    @endforeach
                </div>

                <!-- What Can You Build -->
                <div class="mb-10 text-center">
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6 leading-tight">Build Different Types
                        of Websites with AI</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                        Create a website that fits your goal without building every page from scratch. cloudcarehost’s
                        AI Website Builder can help create a strong starting point for business websites, portfolios,
                        landing pages, blogs, agency sites, service websites, personal websites, and online stores.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
                    @php
                        $buildTypes = [
                            'Business Websites' => 'Create a professional online presence with pages for your business, services, team, contact details, and other essential information.',
                            'Portfolio Websites' => 'Showcase your work, skills, projects, and experience through a clean website designed to put your best work in focus.',
                            'Landing Pages' => 'Build focused landing pages for products, services, campaigns, promotions, or specific marketing goals.',
                            'Blogs' => 'Create a content-focused website for publishing articles, guides, news, and industry insights in an organized layout.',
                            'Agency Websites' => 'Present your agency’s services, expertise, projects, and client-focused solutions in one professional website.',
                            'Service Websites' => 'Give potential customers a clear view of what you offer, why it matters, and how they can get in touch.',
                            'Personal Websites' => 'Build a simple personal website for your profile, interests, professional background, or individual projects.',
                            'Online Stores' => 'Create a product-focused website with dedicated sections for products, categories, store information, and customer interactions.'
                        ];
                    @endphp
                    @foreach($buildTypes as $bt => $desc)
                        <div
                            class="bg-white/60 backdrop-blur-md rounded-2xl p-6 shadow-sm border border-white flex flex-col gap-2">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-2 h-2 rounded-full bg-[#0EA5E9] flex-shrink-0"></div>
                                <span class="font-bold text-gray-800">{{ $bt }}</span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- 8. Online Store & 9. Customize -->
        <section class="py-24 px-4 bg-white/40 backdrop-blur-lg border-y border-white/50 relative z-10">
            <div class="max-w-6xl mx-auto">
                <div class="grid lg:grid-cols-2 gap-20 items-center mb-24">
                    <div>
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Create an Online Store with AI
                        </h2>
                        <ul class="space-y-6">
                            <li class="flex gap-4">
                                <div
                                    class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-[#0EA5E9] text-xl shrink-0">
                                    <i class="fas fa-store"></i></div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Generate Your Store Design</h4>
                                    <p class="text-gray-500">Start with an AI-created storefront based on your products,
                                        business type, and preferred style.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <div
                                    class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-[#0EA5E9] text-xl shrink-0">
                                    <i class="fas fa-box"></i></div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Add Products & Categories</h4>
                                    <p class="text-gray-500">Organize your products into clear categories and create a
                                        structure that makes browsing easier for customers.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <div
                                    class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-[#0EA5E9] text-xl shrink-0">
                                    <i class="fas fa-pen-fancy"></i></div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Create Product Content</h4>
                                    <p class="text-gray-500">Generate useful product descriptions and supporting content
                                        to help visitors understand what you offer.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <div
                                    class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-[#0EA5E9] text-xl shrink-0">
                                    <i class="fas fa-palette"></i></div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Customize Your Store</h4>
                                    <p class="text-gray-500">Adjust the layout, branding, images, sections, and other
                                        elements to create a storefront that feels like your own.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <div
                                    class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-[#0EA5E9] text-xl shrink-0">
                                    <i class="fas fa-cogs"></i></div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Manage Your Online Store</h4>
                                    <p class="text-gray-500">Keep your products, pages, and store content organized so
                                        you can make updates as your business changes.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="relative">
                        <x-site-image media-key="ai-website-builder.ecommerce.primary" id="ecommerce"
                            class="rounded-[3rem] shadow-2xl skew-y-3 transform transition hover:skew-y-0 duration-500 relative z-10 border-4 border-white" />
                        <div
                            class="absolute -bottom-10 -left-10 w-40 h-40 bg-blue-400 rounded-full mix-blend-multiply filter blur-2xl opacity-70 animate-blob">
                        </div>
                        <div
                            class="absolute -top-10 -right-10 w-40 h-40 bg-purple-400 rounded-full mix-blend-multiply filter blur-2xl opacity-70 animate-blob animation-delay-2000">
                        </div>
                    </div>
                </div>

                <div class="grid lg:grid-cols-2 gap-20 items-center">
                    <div class="order-2 lg:order-1 relative">
                        <div class="clay-card p-10 grid grid-cols-2 gap-6 relative z-10">
                            @php
                                $customizes = [
                                    'Edit Website Content' => 'Rewrite headings, descriptions, buttons, and other text to match your brand and message.',
                                    'Customize Colors & Fonts' => 'Choose colors and typography that create a visual identity consistent with your brand.',
                                    'Modify Page Sections' => 'Change, rearrange, or refine individual sections without rebuilding the entire page.',
                                    'Add New Pages' => 'Expand your website with new pages when you introduce additional services, products, or content.',
                                    'Change Images & Media' => 'Replace existing visuals with your own images and media to give the website a more authentic feel.',
                                    'Make AI-Assisted Changes' => 'Use AI to refine selected content and make improvements without manually rewriting everything.',
                                    'Update Your Website Anytime' => 'Keep your website current by making changes whenever your business, offers, or content evolves.'
                                ];
                            @endphp
                            @foreach($customizes as $title => $desc)
                                <div
                                    class="bg-gray-50 rounded-2xl p-4 shadow-inner border border-gray-100 {{ $loop->last ? 'col-span-2' : '' }}">
                                    <h4 class="font-bold text-gray-800 text-sm mb-1">{{ $title }}</h4>
                                    <p class="text-xs text-gray-600">{{ $desc }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="order-1 lg:order-2">
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6 leading-tight">Your Website, Your
                            Way</h2>
                        <h3 class="text-xl font-bold text-[#0EA5E9] mb-4">Can I edit an AI-generated website? Yes!</h3>
                        <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                            AI gives you the starting point, but you stay in control of the final website. Make changes
                            to the content, design, pages, and media whenever you want.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 10. AI for Beginners & 11. AI + Hosting & 12. Security -->
        <section class="py-24 relative z-10">
            <div class="max-w-6xl mx-auto px-4">

                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Build a Website Without Coding</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-12">You don't need to know HTML, CSS, or
                        JavaScript to get a website online. cloudcarehost’s AI Website Builder takes care of the
                        technical foundation, so beginners can start with an idea, make simple changes, and publish a
                        working website without writing code.</p>

                    <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-4">
                        <div class="bg-white/60 backdrop-blur rounded-2xl p-5 border border-white text-left">
                            <h4 class="font-bold text-gray-900 text-sm mb-2">No Coding Experience Required</h4>
                            <p class="text-xs text-gray-600">Start building even if you have never worked with website
                                code or development tools.</p>
                        </div>
                        <div class="bg-white/60 backdrop-blur rounded-2xl p-5 border border-white text-left">
                            <h4 class="font-bold text-gray-900 text-sm mb-2">Simple Website Creation</h4>
                            <p class="text-xs text-gray-600">Describe what you want and let AI turn your idea into a
                                website structure you can work with.</p>
                        </div>
                        <div class="bg-white/60 backdrop-blur rounded-2xl p-5 border border-white text-left">
                            <h4 class="font-bold text-gray-900 text-sm mb-2">AI-Assisted Content Creation</h4>
                            <p class="text-xs text-gray-600">Get help turning basic information about your business or
                                idea into website-ready content.</p>
                        </div>
                        <div class="bg-white/60 backdrop-blur rounded-2xl p-5 border border-white text-left">
                            <h4 class="font-bold text-gray-900 text-sm mb-2">Easy Website Editing</h4>
                            <p class="text-xs text-gray-600">Make changes visually instead of opening code files or
                                dealing with complicated development settings.</p>
                        </div>
                        <div class="bg-white/60 backdrop-blur rounded-2xl p-5 border border-white text-left">
                            <h4 class="font-bold text-gray-900 text-sm mb-2">Simple Publishing Process</h4>
                            <p class="text-xs text-gray-600">Once your website is ready, publish it online without going
                                through a lengthy technical setup.</p>
                        </div>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-12 mb-24">
                    <!-- Builder + Hosting -->
                    <div class="clay-card p-10">
                        <div class="text-4xl text-[#0EA5E9] mb-6"><i class="fas fa-server"></i></div>
                        <h3 class="text-3xl font-black text-gray-900 mb-4">Build, Host, and Manage Your Website in One
                            Place</h3>
                        <p class="text-gray-600 mb-6 text-sm">Creating a website is only the first step. cloudcarehost
                            brings website creation and hosting together, giving you a single place to get your site
                            online and manage it after launch.</p>
                        <ul class="space-y-4">
                            <li class="flex gap-3 text-sm"><i class="fas fa-check text-[#0EA5E9] mt-1"></i>
                                <div><strong class="text-gray-800">AI Website Builder & Hosting:</strong> Create your
                                    website with AI and host it through cloudcarehost, so you don't need to arrange
                                    separate hosting for your new site.</div>
                            </li>
                            <li class="flex gap-3 text-sm"><i class="fas fa-check text-[#0EA5E9] mt-1"></i>
                                <div><strong class="text-gray-800">Custom Domain Support:</strong> Give your website a
                                    professional web address with a custom domain. Domain registration can be arranged
                                    through cloudcarehost.</div>
                            </li>
                            <li class="flex gap-3 text-sm"><i class="fas fa-check text-[#0EA5E9] mt-1"></i>
                                <div><strong class="text-gray-800">SSL Protection:</strong> Protect data exchanged
                                    between your visitors and website with SSL, helping provide a safer browsing
                                    experience and a secure HTTPS connection.</div>
                            </li>
                            <li class="flex gap-3 text-sm"><i class="fas fa-check text-[#0EA5E9] mt-1"></i>
                                <div><strong class="text-gray-800">Reliable Hosting Infrastructure:</strong> Your
                                    website runs on cloudcarehost's hosting infrastructure, providing the server
                                    environment needed to keep your site accessible online.</div>
                            </li>
                            <li class="flex gap-3 text-sm"><i class="fas fa-check text-[#0EA5E9] mt-1"></i>
                                <div><strong class="text-gray-800">Business Email:</strong> Create a professional email
                                    address using your domain when business email is included with your selected hosting
                                    plan.</div>
                            </li>
                            <li class="flex gap-3 text-sm"><i class="fas fa-check text-[#0EA5E9] mt-1"></i>
                                <div><strong class="text-gray-800">Website Management:</strong> After publishing,
                                    continue managing your website from the same hosting environment. Update your site,
                                    make changes, and keep your online presence current without moving between multiple
                                    platforms.</div>
                            </li>
                        </ul>
                    </div>

                    <!-- Perf and Security -->
                    <div
                        class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-[36px] p-10 text-white shadow-2xl relative overflow-hidden flex flex-col">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-[#0EA5E9]/20 rounded-full blur-[50px]"></div>
                        <h3 class="text-3xl font-black mb-4 relative z-10">Built for Website Performance and Security
                        </h3>
                        <p class="text-gray-300 mb-6 text-sm relative z-10">A good-looking website should also be
                            dependable when visitors arrive. cloudcarehost combines the hosting environment with
                            essential performance and security measures to help keep your website accessible,
                            responsive, and protected.</p>
                        <div class="space-y-4 relative z-10 flex-grow">
                            <div class="flex gap-3">
                                <i class="fas fa-bolt text-yellow-400 mt-1"></i>
                                <div>
                                    <div class="font-bold text-sm">Fast Website Experience</div>
                                    <div class="text-xs text-gray-400">A well-configured hosting environment helps your
                                        pages load efficiently, giving visitors a smoother browsing experience.</div>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <i class="fas fa-mobile-alt text-blue-400 mt-1"></i>
                                <div>
                                    <div class="font-bold text-sm">Mobile-Friendly Websites</div>
                                    <div class="text-xs text-gray-400">Create websites that adapt to smaller screens, so
                                        visitors can browse comfortably on smartphones and tablets.</div>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <i class="fas fa-lock text-green-400 mt-1"></i>
                                <div>
                                    <div class="font-bold text-sm">SSL Protection</div>
                                    <div class="text-xs text-gray-400">SSL helps encrypt information exchanged between
                                        your website and its visitors while enabling secure HTTPS connections.</div>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <i class="fas fa-shield-alt text-indigo-400 mt-1"></i>
                                <div>
                                    <div class="font-bold text-sm">Website Security</div>
                                    <div class="text-xs text-gray-400">Use essential security measures to reduce common
                                        website risks and provide visitors with a safer environment.</div>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <i class="fas fa-network-wired text-pink-400 mt-1"></i>
                                <div>
                                    <div class="font-bold text-sm">Reliable Hosting Infrastructure</div>
                                    <div class="text-xs text-gray-400">Your website runs on dependable hosting
                                        infrastructure designed to keep your site available and accessible.</div>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <i class="fas fa-hdd text-red-400 mt-1"></i>
                                <div>
                                    <div class="font-bold text-sm">Website Backups</div>
                                    <div class="text-xs text-gray-400">Backups provide a recovery point for your
                                        website, helping you restore important data if something goes wrong.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 13. Create SEO-friendly -->
                <div class="clay-card p-12 max-w-5xl mx-auto">
                    <div class="text-center">
                        <h2 class="text-3xl md:text-4xl font-black text-gray-900 mb-6">Create an SEO-Friendly Website
                            with AI</h2>
                        <p class="text-lg text-gray-600 mb-10 max-w-3xl mx-auto">AI can help create a website that is
                            easier for search engines to understand from the beginning. Build organized pages, prepare
                            search-focused content, and manage important on-page elements without making SEO a separate
                            development task.</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 border border-gray-100 p-5 rounded-2xl">
                            <h4 class="font-bold text-gray-900 mb-1">SEO-Friendly Website Structure</h4>
                            <p class="text-sm text-gray-600">Create logically organized pages with clear headings and
                                sections that make your content easier to understand.</p>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 p-5 rounded-2xl">
                            <h4 class="font-bold text-gray-900 mb-1">Editable Meta Titles & Descriptions</h4>
                            <p class="text-sm text-gray-600">Customize the metadata that helps search engines and users
                                understand what each page is about.</p>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 p-5 rounded-2xl">
                            <h4 class="font-bold text-gray-900 mb-1">Search-Friendly Content</h4>
                            <p class="text-sm text-gray-600">Create useful, relevant content around the topics your
                                audience is searching for, then refine it to match your brand.</p>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 p-5 rounded-2xl">
                            <h4 class="font-bold text-gray-900 mb-1">Mobile-Friendly Design</h4>
                            <p class="text-sm text-gray-600">Give mobile visitors a consistent experience with layouts
                                designed to work across different screen sizes.</p>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 p-5 rounded-2xl">
                            <h4 class="font-bold text-gray-900 mb-1">Image Optimization</h4>
                            <p class="text-sm text-gray-600">Use relevant images with descriptive text and appropriate
                                sizing to support usability and page performance.</p>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 p-5 rounded-2xl">
                            <h4 class="font-bold text-gray-900 mb-1">Clean Page Structure</h4>
                            <p class="text-sm text-gray-600">Keep pages organized with clear content hierarchy,
                                meaningful sections, and straightforward navigation.</p>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 p-5 rounded-2xl md:col-span-2">
                            <h4 class="font-bold text-gray-900 mb-1">AI Search Visibility</h4>
                            <p class="text-sm text-gray-600">Create clear, well-structured content that can be easier
                                for search systems and AI-powered search experiences to interpret.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- 14. Who Can Use & 15. AI vs Traditional Table -->
        <section class="py-24 bg-white/30 backdrop-blur-md relative z-10">
            <div class="max-w-6xl mx-auto px-4">

                <h2 class="text-4xl text-center font-black text-gray-900 mb-16">Who Can Use an AI Website Builder?</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-32">
                    @php
                        $users = [
                            'Small Business Owners' => 'Create a professional website for your business, services, location, contact details, and customer information.',
                            'Entrepreneurs & Startups' => 'Launch a website quickly to validate an idea, introduce a new business, or build an early online presence.',
                            'Freelancers' => 'Showcase your skills, services, previous work, and contact information through a professional portfolio or personal website.',
                            'Agencies' => 'Create websites for your own agency or use AI-assisted workflows to establish website foundations for different projects.',
                            'Bloggers & Creators' => 'Build a home for your articles, ideas, projects, and creative work without dealing with complex development tools.',
                            'Professionals & Consultants' => 'Present your expertise, services, experience, and professional profile in one easy-to-manage website.',
                            'Ecommerce Businesses' => 'Create an online storefront with product-focused pages, categories, and content designed around your business.',
                        ];
                    @endphp
                    @foreach($users as $u => $desc)
                        <div class="clay-card p-6">
                            <h4 class="font-bold text-gray-900 mb-2">{{ $u }}</h4>
                            <p class="text-sm text-gray-600">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mb-12">
                    <h2 class="text-4xl font-black text-gray-900 mb-6">AI Builder vs Traditional Development</h2>
                </div>

                <div class="overflow-x-auto bg-white rounded-[2rem] shadow-xl border border-gray-100 mb-16">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="p-6 text-xl font-bold text-[#0EA5E9] w-1/2">AI Website Builder</th>
                                <th class="p-6 text-xl font-bold text-gray-500 w-1/2">Traditional Website Development
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-lg">
                            <tr>
                                <td class="p-6 text-gray-800 font-medium">Faster starting point</td>
                                <td class="p-6 text-gray-600">Requires more development time</td>
                            </tr>
                            <tr>
                                <td class="p-6 text-gray-800 font-medium">No coding required</td>
                                <td class="p-6 text-gray-600">Usually involves coding or a developer</td>
                            </tr>
                            <tr>
                                <td class="p-6 text-gray-800 font-medium">AI helps create layouts and content</td>
                                <td class="p-6 text-gray-600">Design and development are handled manually</td>
                            </tr>
                            <tr>
                                <td class="p-6 text-gray-800 font-medium">Easier for beginners to manage</td>
                                <td class="p-6 text-gray-600">Offers deeper technical control</td>
                            </tr>
                            <tr>
                                <td class="p-6 text-gray-800 font-medium">Suitable for standard business websites and
                                    common use cases</td>
                                <td class="p-6 text-gray-600">Better suited to highly customized or complex websites
                                </td>
                            </tr>
                            <tr>
                                <td class="p-6 text-gray-800 font-medium">Generally simpler to launch and maintain</td>
                                <td class="p-6 text-gray-600">May require ongoing developer support</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="grid md:grid-cols-2 gap-12">
                    <div class="bg-blue-50 rounded-[2rem] p-8 border border-blue-100 text-center">
                        <h3 class="text-2xl font-black text-gray-900 mb-4">When Should You Use an AI Website Builder?
                        </h3>
                        <p class="text-gray-700 leading-relaxed max-w-2xl mx-auto">Choose an AI website builder when you
                            want to launch a website quickly, have limited technical experience, or need a practical
                            website for a business, portfolio, blog, landing page, or similar purpose. It is
                            particularly useful when speed and simplicity matter more than extensive custom development.
                        </p>
                    </div>
                    <div class="bg-gray-100 rounded-[2rem] p-8 border border-gray-200 text-center">
                        <h3 class="text-2xl font-black text-gray-900 mb-4">When Is Custom Website Development Better?
                        </h3>
                        <p class="text-gray-700 leading-relaxed max-w-2xl mx-auto">Custom development makes more sense
                            when a website requires unique functionality, complex integrations, advanced user workflows,
                            or highly specific technical requirements. A developer can build functionality beyond the
                            standard capabilities of an AI website builder and provide greater control over the
                            underlying code.</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- 16. Why cloudcarehost & 17. Growth -->
        <section class="py-24 bg-gray-900 text-white relative overflow-hidden z-10">
            <div
                class="absolute inset-0 bg-[radial-gradient(#374151_1px,transparent_1px)] [background-size:24px_24px] opacity-20">
            </div>
            <div class="max-w-6xl mx-auto px-4 relative z-10 grid lg:grid-cols-2 gap-20">

                <div>
                    <h2 class="text-4xl font-black mb-6">Why Choose cloudcarehost AI Website Builder?</h2>
                    <p class="text-gray-300 text-lg mb-8 leading-relaxed max-w-xl">cloudcarehost brings AI-assisted
                        website creation and hosting together, giving you a simpler way to move from an initial idea to
                        a live website and continue managing it as your needs grow.</p>
                    <ul class="space-y-6 text-sm text-gray-200">
                        <li class="flex items-start gap-4">
                            <div
                                class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1">
                                <i class="fas fa-magic"></i></div>
                            <div><strong class="text-white text-base">AI-Powered Website Creation:</strong> Turn a basic
                                idea into a website foundation with AI-assisted layouts, pages, and content.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div
                                class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1">
                                <i class="fas fa-user-graduate"></i></div>
                            <div><strong class="text-white text-base">Beginner-Friendly Website Building:</strong> Start
                                without coding knowledge or complicated development tools, making website creation more
                                approachable for first-time users.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div
                                class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1">
                                <i class="fas fa-sliders-h"></i></div>
                            <div><strong class="text-white text-base">Easy Website Customization:</strong> Adjust your
                                website's content and visual elements so the finished site reflects your brand rather
                                than looking like a generic template.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div
                                class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1">
                                <i class="fas fa-server"></i></div>
                            <div><strong class="text-white text-base">Website Hosting in One Platform:</strong> Create
                                your website and host it through the same platform instead of managing separate
                                website-building and hosting services.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div
                                class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1">
                                <i class="fas fa-tachometer-alt"></i></div>
                            <div><strong class="text-white text-base">Performance-Focused Infrastructure:</strong> Host
                                your website on infrastructure designed to provide a reliable environment for everyday
                                website traffic.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div
                                class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1">
                                <i class="fas fa-shield-alt"></i></div>
                            <div><strong class="text-white text-base">Website Security:</strong> Use essential security
                                features such as SSL to help protect your website and provide visitors with a safer
                                browsing experience.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div
                                class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1">
                                <i class="fas fa-headset"></i></div>
                            <div><strong class="text-white text-base">Customer Support:</strong> Get assistance when you
                                need help with your hosting or website-related setup and management.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div
                                class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1">
                                <i class="fas fa-chart-line"></i></div>
                            <div><strong class="text-white text-base">Scalable Hosting Options:</strong> Move to a
                                hosting option that better matches your website's requirements as traffic, content, or
                                business needs increase.</div>
                        </li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-4xl font-black mb-6 text-[#0EA5E9]">Grow Your Website After Launch</h2>
                    <p class="text-gray-300 text-lg mb-8 leading-relaxed max-w-xl">Publishing your website is the
                        beginning, not the finish line. Keep improving your online presence as your audience and
                        business evolve.</p>
                    <div class="clay-card p-10 shadow-none backdrop-blur-sm">
                        <div class="text-gray-800 font-medium text-lg leading-relaxed mb-8">
                            <div class="flex flex-wrap items-center gap-3 font-bold mb-4">
                                <span class="bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-lg">Create</span> <i
                                    class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                <span class="bg-[#0EA5E9]/20 text-[#0EA5E9] px-3 py-1 rounded-lg">Customize</span> <i
                                    class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                <span class="bg-[#0EA5E9]/30 text-[#0EA5E9] px-3 py-1 rounded-lg">Publish</span> <i
                                    class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                <span class="bg-[#0EA5E9]/50 text-blue-900 px-3 py-1 rounded-lg">Optimize</span> <i
                                    class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                <span class="bg-[#0EA5E9] text-white px-3 py-1 rounded-lg">Grow</span> <i
                                    class="fas fa-chevron-right text-gray-400 text-sm"></i>
                                <span class="bg-gray-900 text-white px-3 py-1 rounded-lg">Scale</span>
                            </div>
                            <p class="text-sm font-normal text-gray-600">Your website can evolve with your goals, from a
                                simple first launch to a stronger online presence built for long-term growth.</p>
                        </div>
                        <ul class="space-y-4 text-sm text-gray-600">
                            <li><strong class="text-gray-900 text-base block mb-1">Update Your Website</strong> Refresh
                                your information, services, images, offers, and other content to keep your site
                                relevant.</li>
                            <li><strong class="text-gray-900 text-base block mb-1">Add New Pages</strong> Expand your
                                website with pages for new services, products, locations, FAQs, or other useful
                                information.</li>
                            <li><strong class="text-gray-900 text-base block mb-1">Publish Content</strong> Add
                                articles, guides, updates, and other content that gives visitors more reasons to return
                                to your website.</li>
                            <li><strong class="text-gray-900 text-base block mb-1">Improve SEO</strong> Refine your
                                content, page structure, metadata, and other on-page elements to strengthen your search
                                presence over time.</li>
                            <li><strong class="text-gray-900 text-base block mb-1">Promote Your Business</strong> Use
                                your website as a central destination for campaigns, social media, advertising, email
                                marketing, and other promotional efforts.</li>
                            <li><strong class="text-gray-900 text-base block mb-1">Scale Your Hosting</strong> When your
                                website grows beyond its current requirements, choose a hosting solution with the
                                resources needed to support the next stage.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </section>

        <!-- Data Center Section -->
        <section class="py-24 px-4 bg-white/40 backdrop-blur-lg border-y border-white/50 relative z-10">
            <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-2/3">
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Choose Your Data Center</h2>
                    <h3 class="text-xl font-bold text-[#0EA5E9] mb-4">Global Data Centers for Faster Performance</h3>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Host your website closer to your audience with data centers in <span
                            class="font-bold text-gray-800">New York (USA)</span>, <span
                            class="font-bold text-gray-800">London (UK)</span>, <span
                            class="font-bold text-gray-800">Singapore</span>, and <span
                            class="font-bold text-gray-800">Mumbai (India)</span>. A nearby location can help reduce
                        latency and improve website responsiveness.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <span class="clay-pill px-6 py-2 text-sm font-bold text-gray-800">New York, USA</span>
                        <span class="clay-pill px-6 py-2 text-sm font-bold text-gray-800">London, UK</span>
                        <span class="clay-pill px-6 py-2 text-sm font-bold text-gray-800">Singapore</span>
                        <span class="clay-pill px-6 py-2 text-sm font-bold text-gray-800">Mumbai, India</span>
                    </div>
                </div>
                <div class="md:w-1/3 flex justify-center relative z-10">
                    <img src="{{ asset('images/cch dc.jpeg') }}" alt="CloudCareHost Global Data Centers - High Performance Web Hosting Infrastructure" title="CloudCareHost Global Data Centers" loading="lazy"
                        class="w-full max-w-full h-auto">
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="py-24 relative z-10">
            <div class="max-w-6xl mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">What Our Customers Say</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Choosing a website builder is easier when you can
                        see how other customers actually use it. Here are a few examples of the kind of feedback you can
                        feature from verified cloudcarehost customers.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8 mb-16">
                    <div class="clay-card p-8 flex flex-col relative group">
                        <div class="text-yellow-400 mb-4 text-sm flex gap-1"><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i></div>
                        <p class="text-gray-600 italic mb-6 leading-relaxed flex-grow">“I wanted a basic website for my
                            business and didn't want to spend time learning how to code. The AI builder gave me a useful
                            starting point, and I could make the changes I needed myself.”</p>
                        <div class="font-bold text-gray-900">Alex <span
                                class="font-normal text-sm text-gray-500 block">Small Business Owner</span></div>
                    </div>
                    <div class="clay-card p-8 flex flex-col relative group">
                        <div class="text-yellow-400 mb-4 text-sm flex gap-1"><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i></div>
                        <p class="text-gray-600 italic mb-6 leading-relaxed flex-grow">“The main advantage for me was
                            having the website and hosting together. I could make updates without having to manage
                            several different services.”</p>
                        <div class="font-bold text-gray-900">Priya <span
                                class="font-normal text-sm text-gray-500 block">Freelancer</span></div>
                    </div>
                    <div class="clay-card p-8 flex flex-col relative group">
                        <div class="text-yellow-400 mb-4 text-sm flex gap-1"><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i></div>
                        <p class="text-gray-600 italic mb-6 leading-relaxed flex-grow">“I used the builder to put
                            together a simple portfolio site. The first version wasn't exactly what I wanted, but being
                            able to edit the pages made it easy to adjust.”</p>
                        <div class="font-bold text-gray-900">Asim <span
                                class="font-normal text-sm text-gray-500 block">Designer</span></div>
                    </div>
                </div>

                <div
                    class="flex items-center justify-center gap-4 bg-white/40 rounded-full p-4 mx-auto max-w-sm clay-pill hover:scale-105 transition-transform cursor-pointer mb-16">
                    <div class="text-3xl font-black text-gray-900">4.8/5</div>
                    <div class="text-sm text-gray-600 leading-tight text-left">
                        <div class="text-yellow-400 flex gap-1 mb-1"><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star-half-alt"></i></div>
                        Based on verified customer reviews
                    </div>
                </div>

                <div class="clay-card p-10 text-center max-w-4xl mx-auto bg-blue-50/50">
                    <h2 class="text-3xl font-black text-gray-900 mb-4">Real Websites. Real Experiences.</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">Feature verified customer stories that show what was
                        built, why the customer chose cloudcarehost, and how they use their website today. Keep each
                        story specific and factual rather than relying on broad claims.</p>
                </div>
            </div>
        </section>

        <!-- Support & Contact Us -->
        <section class="py-24 bg-white/30 backdrop-blur-md relative z-10 border-t border-white/50">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Contact Our Team</h2>
                <p class="text-xl text-gray-600 mb-10 leading-relaxed max-w-2xl mx-auto">
                    Every project has unique requirements, and our team is here to help you choose the right solution.
                    Whether you need hosting advice or migration assistance, we'll guide you every step of the way.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="mailto:support@cloudcarehost.com"
                        class="clay-pill px-8 py-4 font-bold text-gray-800 text-lg flex items-center justify-center gap-3 hover:bg-white transition-colors"><i
                            class="fas fa-envelope text-[#0EA5E9]"></i> support@cloudcarehost.com</a>
                    <button onclick="window.Tawk_API ? Tawk_API.toggle() : false"
                        class="clay-btn px-8 py-4 text-lg flex items-center justify-center gap-3 hover:translate-y-[-2px] transition-transform"><i
                            class="fas fa-comments"></i> 24/7 Live Chat</button>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-24 relative z-10">
            <div class="max-w-4xl mx-auto px-4">
                <h2 class="text-4xl font-black text-center text-gray-900 mb-16">Frequently Asked Questions</h2>

                <div class="space-y-6">
                    @php
                        $faqs = [
                            'What is an AI website builder?' => 'An AI website builder uses artificial intelligence to create a website from information about your business, idea, or project. It can generate the structure, design, content, and pages for you to customize.',
                            'How does an AI website builder work?' => 'You describe the website you want to create, and AI generates a starting point based on your requirements. You can then review, edit, customize, and publish the website.',
                            'Can I create a website without coding?' => 'Yes. You can create and customize a website without writing HTML, CSS, JavaScript, or other code. The builder handles the technical foundation while you control the content and design.',
                            'Can I edit an AI-generated website?' => 'Yes. You can modify the generated content, images, sections, colors, fonts, and pages to match your brand and preferences.',
                            'What types of websites can I build with AI?' => 'You can create business websites, portfolios, landing pages, blogs, agency websites, service websites, personal websites, and online stores with an AI website builder.',
                            'Does cloudcarehost provide hosting with its AI Website Builder?' => 'Yes. cloudcarehost combines AI website creation with hosting, allowing you to build, publish, and manage your website through the same platform.'
                        ];
                    @endphp
                    @foreach($faqs as $q => $a)
                        <details
                            class="clay-card p-6 bg-white cursor-pointer group hover:border-[#0EA5E9] transition-colors">
                            <summary
                                class="font-bold text-lg text-gray-900 list-none flex justify-between items-center outline-none">
                                {{ $q }}
                                <i class="fas fa-plus text-[#0EA5E9] group-open:rotate-45 transition-transform"></i>
                            </summary>
                            <p class="mt-4 text-gray-600 leading-relaxed">{{ $a }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- 23. Final CTA -->
        <section class="py-32 relative text-center z-10 overflow-hidden">
            <div class="absolute inset-0 bg-[#0EA5E9]/5"></div>
            <div class="max-w-4xl mx-auto px-4 relative z-10">
                <h2 class="text-5xl md:text-6xl font-black text-gray-900 mb-6 tracking-tight">Build Your Website <br />
                    with AI Today</h2>
                <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto">Turn your idea into a professional website
                    without starting from scratch. Create with AI, customize it to fit your needs, and get your website
                    online with cloudcarehost.</p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                    <a href="#plans" class="clay-btn px-12 py-5 text-xl text-white">Start Building with AI</a>
                    <a href="#plans"
                        class="px-8 py-5 text-lg font-bold text-[#0EA5E9] hover:text-blue-800 transition-colors">View
                        Plans <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

    </div>

    <!-- Smooth Additions for UI (JS for FAQs if needed, but styling here mimics static openness for simplicity or can be handled via Alpine/vanilla) -->
</x-user-layout>