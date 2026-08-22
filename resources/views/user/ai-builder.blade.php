<x-user-layout>
    <!-- Custom CSS for Premium Claymorphism/Neumorphism -->
    <style>
        .ai-theme-bg { background-color: #f3f6fa; }
        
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
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
    </style>

    <div class="ai-theme-bg overflow-hidden pt-[110px] text-gray-800 font-sans">

        <!-- 1. HERO SECTION -->
        <section class="relative pt-12 pb-24 md:pt-20 md:pb-32 px-4 z-10">
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-[#0EA5E9]/10 rounded-full blur-[100px] -z-10 translate-x-1/3 -translate-y-1/4"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-500/10 rounded-full blur-[100px] -z-10 -translate-x-1/2 translate-y-1/3"></div>

            <div class="max-w-6xl mx-auto text-center relative">
                <span class="clay-pill px-6 py-2 text-[#0EA5E9] font-bold text-sm uppercase tracking-widest mb-6 inline-block">The Future of Web Design</span>
                
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-[1.15] tracking-tight">
                    AI Website Builder <br class="hidden md:block"/> 
                    <span class="gradient-text">Create a Website with AI</span>
                </h1>
                
                <p class="text-xl md:text-2xl text-gray-600 mb-12 max-w-3xl mx-auto leading-relaxed">
                    Transform your vision into a stunning, fully-functional website in simply minutes. Just describe what you want, and let our intelligent engine build, design, and optimize it for you.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                    <a href="#plans" class="clay-btn px-10 py-5 text-lg flex items-center gap-3">
                        Start Building with AI <i class="fas fa-magic"></i>
                    </a>
                    <a href="#features" class="font-bold text-gray-600 hover:text-[#0EA5E9] transition-colors flex items-center gap-2">
                        Explore Features <i class="fas fa-arrow-down"></i>
                    </a>
                </div>
            </div>
            
            <!-- Hero Mockup Abstract -->
            <div class="max-w-5xl mx-auto mt-20 relative">
                <div class="clay-card aspect-[16/9] w-full flex items-center justify-center p-8 relative overflow-hidden group">
                    <img src="https://images.unsplash.com/photo-1618761714954-0b8cd0026356?auto=format&fit=crop&q=80&w=1200" alt="Dashboard AI Editor" class="rounded-2xl shadow-xl w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent flex items-center justify-center">
                        <div class="bg-white/90 backdrop-blur-md p-6 rounded-3xl shadow-2xl flex items-center gap-4 animate-bounce">
                            <div class="w-12 h-12 bg-[#0EA5E9] rounded-full flex items-center justify-center text-white"><i class="fas fa-hammer"></i></div>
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
                    <div class="font-bold text-gray-800">AI-Powered Creation</div>
                </div>
                <div>
                    <div class="text-3xl text-[#0EA5E9] mb-2"><i class="fas fa-code-branch"></i></div>
                    <div class="font-bold text-gray-800">No Coding Required</div>
                </div>
                <div>
                    <div class="text-3xl text-[#0EA5E9] mb-2"><i class="fas fa-paint-brush"></i></div>
                    <div class="font-bold text-gray-800">Easy Customization</div>
                </div>
                <div>
                    <div class="text-3xl text-[#0EA5E9] mb-2"><i class="fas fa-server"></i></div>
                    <div class="font-bold text-gray-800">Reliable Hosting</div>
                </div>
            </div>
        </section>

        <!-- 3. PLANS SECTION (Placeholder or standard cards) -->
        <section id="plans" class="py-24 relative z-10">
            <div class="max-w-6xl mx-auto px-4 text-center">
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Choose Your Plan</h2>
                <p class="text-xl text-gray-600 mb-16 max-w-2xl mx-auto">All plans include the AI Website Builder, Secure Hosting, and a free SSL Certificate.</p>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Basic -->
                    <div class="clay-card p-10 flex flex-col" style="border-width: 2px; border-color: #0EA5E9;">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Starter AI</h3>
                        <div class="text-4xl font-black text-[#0EA5E9] mb-6">$4.99<span class="text-xl text-gray-500 font-medium">/mo</span></div>
                        <ul class="text-left space-y-4 mb-8 flex-1">
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Unmetered AI Generation</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> 1 Website Built</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Free SSL Certificate</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> 10GB NVMe Storage</li>
                        </ul>
                        <button class="w-full clay-btn py-4 text-white">Select Plan</button>
                    </div>
                    <!-- Pro -->
                    <div class="clay-card p-10 flex flex-col transform scale-105 relative" style="border-width: 2px; border-color: #0EA5E9;">
                        <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center"><span class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">Most Popular</span></div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Pro AI Engine</h3>
                        <div class="text-4xl font-black text-[#0EA5E9] mb-6">$9.99<span class="text-xl text-gray-500 font-medium">/mo</span></div>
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
                        <div class="text-4xl font-black text-[#0EA5E9] mb-6">$19.99<span class="text-xl text-gray-500 font-medium">/mo</span></div>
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
                    <span class="text-[#0EA5E9] font-bold uppercase tracking-widest text-sm mb-3 block">What is it?</span>
                    <h2 class="text-4xl md:text-5xl font-black mb-6 text-gray-900 leading-tight">What Is an AI Website Builder?</h2>
                    <p class="text-xl text-gray-600 mb-10 leading-relaxed">
                        An AI website builder is an intelligent platform that uses artificial intelligence to automatically generate, design, and structure a complete website based on brief text descriptions or prompts provided by the user.
                    </p>
                    
                    <h3 class="text-2xl font-bold mb-6 text-gray-900">How AI Simplifies Website Creation</h3>
                    <ul class="space-y-4 text-gray-600 font-medium">
                        <li class="flex items-center gap-3"><i class="fas fa-check-circle text-green-500"></i> Website structure logic automatically mapped</li>
                        <li class="flex items-center gap-3"><i class="fas fa-check-circle text-green-500"></i> Design generated perfectly to match your brand</li>
                        <li class="flex items-center gap-3"><i class="fas fa-check-circle text-green-500"></i> Coprompted SEO-ready content inserted</li>
                        <li class="flex items-center gap-3"><i class="fas fa-check-circle text-green-500"></i> Curated Images placed intelligently</li>
                        <li class="flex items-center gap-3"><i class="fas fa-check-circle text-green-500"></i> Instant Page creation without dragging blocks</li>
                        <li class="flex items-center gap-3"><i class="fas fa-check-circle text-green-500"></i> Granular manual customization post-generation</li>
                    </ul>
                </div>
                
                <div class="relative">
                    <div class="clay-card p-10 relative z-10">
                        <h2 class="text-3xl font-black text-gray-900 mb-10">Create Your Website with AI in Four Simple Steps</h2>
                        
                        <div class="space-y-8 relative before:absolute before:inset-0 before:ml-6 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-300 before:to-transparent">
                            <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                <div class="flex items-center justify-center w-12 h-12 rounded-full border-4 border-white bg-[#0EA5E9] text-white font-bold shrink-0 z-10 shadow-lg">1</div>
                                <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-[1.5rem] bg-white shadow-sm border border-gray-100 ml-4 md:ml-0 md:mr-8">
                                    <h3 class="font-bold text-gray-900 mb-1">Describe Your Website</h3>
                                </div>
                            </div>
                            <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active text-right">
                                <div class="flex items-center justify-center w-12 h-12 rounded-full border-4 border-white bg-[#0EA5E9] text-white font-bold shrink-0 z-10 shadow-lg">2</div>
                                <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-[1.5rem] bg-white shadow-sm border border-gray-100 ml-4 md:ml-8 md:mr-0 text-left">
                                    <h3 class="font-bold text-gray-900 mb-1">Generate Your Website</h3>
                                </div>
                            </div>
                            <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                <div class="flex items-center justify-center w-12 h-12 rounded-full border-4 border-white bg-[#0EA5E9] text-white font-bold shrink-0 z-10 shadow-lg">3</div>
                                <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-[1.5rem] bg-white shadow-sm border border-gray-100 ml-4 md:ml-0 md:mr-8 text-left">
                                    <h3 class="font-bold text-gray-900 mb-1">Customize Your Website</h3>
                                </div>
                            </div>
                            <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active text-right">
                                <div class="flex items-center justify-center w-12 h-12 rounded-full border-4 border-white bg-[#0EA5E9] text-white font-bold shrink-0 z-10 shadow-lg">4</div>
                                <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-[1.5rem] bg-white shadow-sm border border-gray-100 ml-4 md:ml-8 md:mr-0 text-left">
                                    <h3 class="font-bold text-gray-900 mb-1">Publish Your Website</h3>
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
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">Explore the deep feature set that powers your intelligent website creation.</p>
                </div>

                <!-- Features -->
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-32">
                    @php
                        $features = [
                            ['icon' => 'fa-magic', 'title' => 'AI-Powered Website Generation'],
                            ['icon' => 'fa-pen-nib', 'title' => 'AI-Generated Website Content'],
                            ['icon' => 'fa-palette', 'title' => 'AI-Assisted Design'],
                            ['icon' => 'fa-edit', 'title' => 'AI-Powered Website Editing'],
                            ['icon' => 'fa-sliders-h', 'title' => 'Easy Website Customization'],
                            ['icon' => 'fa-mobile-alt', 'title' => 'Responsive Website Design'],
                            ['icon' => 'fa-search', 'title' => 'SEO-Friendly Controls'],
                            ['icon' => 'fa-tachometer-alt', 'title' => 'Simple Website Management'],
                        ];
                    @endphp
                    @foreach($features as $f)
                    <div class="clay-card p-8 flex flex-col items-center text-center hover:scale-105 transition-transform duration-300">
                        <div class="clay-icon-wrap mb-6">
                            <i class="fas {{ $f['icon'] }}"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">{{ $f['title'] }}</h4>
                    </div>
                    @endforeach
                </div>

                <!-- What Can You Build -->
                <div class="grid lg:grid-cols-2 gap-20 items-center">
                    <div>
                        <div class="grid grid-cols-2 gap-6 relative z-10">
                            @php
                                $buildTypes = ['Business Websites', 'Portfolio Websites', 'Landing Pages', 'Blogs', 'Agency Websites', 'Service Websites', 'Personal Websites', 'Online Stores'];
                            @endphp
                            @foreach($buildTypes as $bt)
                            <div class="bg-white/60 backdrop-blur-md rounded-2xl p-6 shadow-sm border border-white flex items-center gap-3">
                                <div class="w-2 h-2 rounded-full bg-[#0EA5E9] flex-shrink-0"></div>
                                <span class="font-bold text-gray-800">{{ $bt }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6 leading-tight">Build Different Types of Websites with AI</h2>
                        <p class="text-xl text-gray-600 mb-10 leading-relaxed">
                            No matter your industry or goal, the AI intelligently structures modules and components suited exactly for your use-case. From corporate business sites to personal portfolios, let AI craft the perfect digital presence.
                        </p>
                        <a href="#plans" class="clay-btn px-8 py-4 inline-flex items-center gap-2 text-white">Start Your Project <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

            </div>
        </section>

        <!-- 8. Online Store & 9. Customize -->
        <section class="py-24 px-4 bg-white/40 backdrop-blur-lg border-y border-white/50 relative z-10">
            <div class="max-w-6xl mx-auto">
                <div class="grid lg:grid-cols-2 gap-20 items-center mb-24">
                    <div>
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Create an Online Store with AI</h2>
                        <ul class="space-y-6">
                            <li class="flex gap-4">
                                <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-[#0EA5E9] text-xl shrink-0"><i class="fas fa-store"></i></div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Generate Your Store Design</h4>
                                    <p class="text-gray-500">Perfectly crafted e-commerce layouts in seconds.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-[#0EA5E9] text-xl shrink-0"><i class="fas fa-box"></i></div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Add Products and Categories</h4>
                                    <p class="text-gray-500">Auto-sorts and structures your product database.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-[#0EA5E9] text-xl shrink-0"><i class="fas fa-pen-fancy"></i></div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Create Product Content</h4>
                                    <p class="text-gray-500">AI auto-writes compelling product descriptions.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-[#0EA5E9] text-xl shrink-0"><i class="fas fa-cogs"></i></div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">Manage Your Online Store</h4>
                                    <p class="text-gray-500">Keep track of orders, inventory, and customization effortlessly.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&q=80&w=800" alt="E-commerce store" class="rounded-[3rem] shadow-2xl skew-y-3 transform transition hover:skew-y-0 duration-500 relative z-10 border-4 border-white">
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-blue-400 rounded-full mix-blend-multiply filter blur-2xl opacity-70 animate-blob"></div>
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-purple-400 rounded-full mix-blend-multiply filter blur-2xl opacity-70 animate-blob animation-delay-2000"></div>
                    </div>
                </div>

                <div class="grid lg:grid-cols-2 gap-20 items-center">
                    <div class="order-2 lg:order-1 relative">
                        <div class="clay-card p-10 grid grid-cols-2 gap-6 relative z-10">
                            @php
                                $customizes = ['Edit Website Content', 'Customize Colors and Fonts', 'Modify Page Sections', 'Add New Pages', 'Change Images and Media', 'Make AI-Assisted Changes', 'Update Your Website Anytime'];
                            @endphp
                            @foreach($customizes as $index => $c)
                            <div class="bg-gray-50 rounded-2xl p-5 shadow-inner border border-gray-100 {{ $index == 6 ? 'col-span-2 text-center' : '' }}">
                                <span class="font-bold text-gray-800 text-sm">{{ $c }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="order-1 lg:order-2">
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6 leading-tight">Your Website, Your Way</h2>
                        <h3 class="text-xl font-bold text-[#0EA5E9] mb-4">Can I edit an AI-generated website? Yes!</h3>
                        <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                            The AI builds the heavy lifting, but the steering wheel is yours. You have full granular control over every aspect of the output. 
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 10. AI for Beginners & 11. AI + Hosting & 12. Security -->
        <section class="py-24 relative z-10">
            <div class="max-w-6xl mx-auto px-4">
                
                <div class="text-center mb-20">
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Build a Website Without Coding</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">No coding experience required. Enjoy simple website creation guided by AI, with effortless editing and a simple publishing process.</p>
                </div>

                <div class="grid md:grid-cols-2 gap-12 mb-24">
                    <!-- Builder + Hosting -->
                    <div class="clay-card p-10">
                        <div class="text-4xl text-[#0EA5E9] mb-6"><i class="fas fa-server"></i></div>
                        <h3 class="text-3xl font-black text-gray-900 mb-6">Build, Host, and Manage in One Place</h3>
                        <ul class="space-y-4">
                            <li class="flex gap-3"><i class="fas fa-check text-[#0EA5E9] mt-1"></i> <strong class="text-gray-800">Builder + Hosting:</strong> Auto-deployed to CloudCareHost infrastructure seamlessly.</li>
                            <li class="flex gap-3"><i class="fas fa-check text-[#0EA5E9] mt-1"></i> <strong class="text-gray-800">Custom Domain Support:</strong> Register or map your own unique web address.</li>
                            <li class="flex gap-3"><i class="fas fa-check text-[#0EA5E9] mt-1"></i> <strong class="text-gray-800">SSL Protection:</strong> Bank-grade encryption included free.</li>
                            <li class="flex gap-3"><i class="fas fa-check text-[#0EA5E9] mt-1"></i> <strong class="text-gray-800">Business Email:</strong> Professional email addresses linked to your domain.</li>
                            <li class="flex gap-3"><i class="fas fa-check text-[#0EA5E9] mt-1"></i> <strong class="text-gray-800">Website Management:</strong> Dashboard access to control your online empire.</li>
                        </ul>
                    </div>

                    <!-- Perf and Security -->
                    <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-[36px] p-10 text-white shadow-2xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-[#0EA5E9]/20 rounded-full blur-[50px]"></div>
                        <div class="text-4xl text-[#0EA5E9] mb-6 relative z-10"><i class="fas fa-shield-alt"></i></div>
                        <h3 class="text-3xl font-black mb-6 relative z-10">Built for Website Performance and Security</h3>
                        <div class="grid grid-cols-2 gap-6 relative z-10 mt-8">
                            <div class="bg-white/10 backdrop-blur rounded-2xl p-4"><i class="fas fa-bolt mb-2 text-yellow-400"></i><br/>Fast Website Experience</div>
                            <div class="bg-white/10 backdrop-blur rounded-2xl p-4"><i class="fas fa-mobile-alt mb-2 text-blue-400"></i><br/>Mobile-Friendly</div>
                            <div class="bg-white/10 backdrop-blur rounded-2xl p-4"><i class="fas fa-lock mb-2 text-green-400"></i><br/>SSL Protection</div>
                            <div class="bg-white/10 backdrop-blur rounded-2xl p-4"><i class="fas fa-user-shield mb-2 text-indigo-400"></i><br/>Website Security</div>
                            <div class="bg-white/10 backdrop-blur rounded-2xl p-4"><i class="fas fa-network-wired mb-2 text-pink-400"></i><br/>Reliable Infrastructure</div>
                            <div class="bg-white/10 backdrop-blur rounded-2xl p-4"><i class="fas fa-hdd mb-2 text-red-400"></i><br/>Website Backups</div>
                        </div>
                    </div>
                </div>

                <!-- 13. Create SEO-friendly -->
                <div class="clay-card p-12 text-center max-w-4xl mx-auto">
                    <h2 class="text-3xl md:text-4xl font-black text-gray-900 mb-6">Create an SEO-Friendly Website with AI</h2>
                    <p class="text-lg text-gray-600 mb-10">Our AI Builder constructs semantic, clean markup and automatically provides tools designed to rank you higher on search engines.</p>
                    
                    <div class="flex flex-wrap justify-center gap-4">
                        <span class="bg-white border border-gray-200 px-5 py-2 rounded-full font-bold text-gray-700 shadow-sm">SEO-Friendly Structure</span>
                        <span class="bg-white border border-gray-200 px-5 py-2 rounded-full font-bold text-gray-700 shadow-sm">Editable Meta Tags</span>
                        <span class="bg-white border border-gray-200 px-5 py-2 rounded-full font-bold text-gray-700 shadow-sm">Search-Friendly Content</span>
                        <span class="bg-white border border-gray-200 px-5 py-2 rounded-full font-bold text-gray-700 shadow-sm">Mobile-Responsive</span>
                        <span class="bg-white border border-gray-200 px-5 py-2 rounded-full font-bold text-gray-700 shadow-sm">Image Optimization</span>
                        <span class="bg-white border border-gray-200 px-5 py-2 rounded-full font-bold text-gray-700 shadow-sm">Clean Page Structure</span>
                    </div>
                </div>

            </div>
        </section>

        <!-- 14. Who Can Use & 15. AI vs Traditional Table -->
        <section class="py-24 bg-white/30 backdrop-blur-md relative z-10">
            <div class="max-w-6xl mx-auto px-4">
                
                <h2 class="text-4xl text-center font-black text-gray-900 mb-16">Who Can Use an AI Website Builder?</h2>
                <div class="flex flex-wrap justify-center gap-4 mb-32">
                    @php
                        $users = ['Small Business Owners', 'Entrepreneurs', 'Startups', 'Freelancers', 'Agencies', 'Bloggers and Creators', 'Professionals and Consultants', 'Ecommerce Businesses'];
                    @endphp
                    @foreach($users as $u)
                        <div class="clay-pill px-8 py-4 font-bold text-gray-800 text-lg hover:bg-[#0EA5E9] hover:text-white cursor-pointer transition-colors">{{ $u }}</div>
                    @endforeach
                </div>

                <div class="text-center mb-12">
                    <h2 class="text-4xl font-black text-gray-900 mb-6">AI Builder vs Traditional Development</h2>
                </div>
                
                <div class="overflow-x-auto bg-white rounded-[2rem] shadow-xl border border-gray-100 mb-16">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="p-6 text-xl font-bold text-gray-900 w-1/3">Feature / Aspect</th>
                                <th class="p-6 text-xl font-bold text-[#0EA5E9] w-1/3">AI Website Builder</th>
                                <th class="p-6 text-xl font-bold text-gray-500 w-1/3">Traditional Development</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-lg">
                            <tr>
                                <td class="p-6 font-bold text-gray-800">Time to Launch</td>
                                <td class="p-6 text-green-600 font-medium">Minutes to Hours</td>
                                <td class="p-6 text-red-500 font-medium">Weeks to Months</td>
                            </tr>
                            <tr>
                                <td class="p-6 font-bold text-gray-800">Cost</td>
                                <td class="p-6 text-green-600 font-medium">Extremely Low (Monthly Sub)</td>
                                <td class="p-6 text-red-500 font-medium">High Upfront Cost ($1k+)</td>
                            </tr>
                            <tr>
                                <td class="p-6 font-bold text-gray-800">Technical Skills Needed</td>
                                <td class="p-6 text-gray-600">None (Prompt & Edit)</td>
                                <td class="p-6 text-gray-600">Coding (HTML/CSS/JS)</td>
                            </tr>
                            <tr>
                                <td class="p-6 font-bold text-gray-800">Maintenance</td>
                                <td class="p-6 text-gray-600">Automated / Managed HTML</td>
                                <td class="p-6 text-gray-600">Manual Updates & Patches</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="grid md:grid-cols-2 gap-12">
                    <div class="bg-blue-50 rounded-[2rem] p-8 border border-blue-100">
                        <h3 class="text-2xl font-black text-gray-900 mb-4">When Should You Use an AI Builder?</h3>
                        <p class="text-gray-700 leading-relaxed">If you need a professional web presence quickly, have a limited budget, want to avoid managing code, and prioritize ease of use. It's the ultimate solution for 90% of business owners and creators.</p>
                    </div>
                    <div class="bg-gray-100 rounded-[2rem] p-8 border border-gray-200">
                        <h3 class="text-2xl font-black text-gray-900 mb-4">When Is Custom Development Better?</h3>
                        <p class="text-gray-700 leading-relaxed">If your project requires highly complex proprietary logic, unique database structures, bespoke software integration, or extreme scalability rules that a standard CMS cannot support.</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- 16. Why CloudCareHost & 17. Growth -->
        <section class="py-24 bg-gray-900 text-white relative overflow-hidden z-10">
            <div class="absolute inset-0 bg-[radial-gradient(#374151_1px,transparent_1px)] [background-size:24px_24px] opacity-20"></div>
            <div class="max-w-6xl mx-auto px-4 relative z-10 grid lg:grid-cols-2 gap-20">
                
                <div>
                    <h2 class="text-4xl font-black mb-10">Why Choose CloudCareHost AI Website Builder?</h2>
                    <ul class="space-y-6 text-lg">
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1"><i class="fas fa-star"></i></div>
                            <div><strong>Beginner-Friendly:</strong> Zero learning curve.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1"><i class="fas fa-server"></i></div>
                            <div><strong>All-in-One:</strong> Website Hosting wrapped in one unified platform.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1"><i class="fas fa-rocket"></i></div>
                            <div><strong>Performance-Focused:</strong> Lightning-fast NVMe servers.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1"><i class="fas fa-shield-alt"></i></div>
                            <div><strong>Total Security:</strong> Automated backups and malware scanning.</div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center shrink-0 mt-1"><i class="fas fa-headset"></i></div>
                            <div><strong>24/7 Support:</strong> Real human customer support anytime you need it.</div>
                        </li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-4xl font-black mb-10 text-[#0EA5E9]">Grow Your Website After Launch</h2>
                    <div class="clay-card p-10 bg-white/5 border-white/10 shadow-none backdrop-blur-sm">
                        <div class="text-gray-300 font-medium text-lg leading-relaxed mb-8">
                            The conceptual journey doesn't end at publishing. It becomes: <br/><br/>
                            <div class="flex flex-wrap items-center gap-3 text-white font-bold">
                                <span class="bg-[#0EA5E9]/20 px-3 py-1 rounded-lg">Create</span> <i class="fas fa-chevron-right text-gray-600 text-sm"></i>
                                <span class="bg-[#0EA5E9]/40 px-3 py-1 rounded-lg">Customize</span> <i class="fas fa-chevron-right text-gray-600 text-sm"></i>
                                <span class="bg-[#0EA5E9]/60 px-3 py-1 rounded-lg">Publish</span> <i class="fas fa-chevron-right text-gray-600 text-sm"></i>
                                <span class="bg-[#0EA5E9]/80 px-3 py-1 rounded-lg">Optimize</span> <i class="fas fa-chevron-right text-gray-600 text-sm"></i>
                                <span class="bg-[#0EA5E9] px-3 py-1 rounded-lg text-white">Grow</span>
                            </div>
                        </div>
                        <ul class="space-y-3 text-gray-400">
                            <li><i class="fas fa-arrow-up mr-2 text-[#0EA5E9]"></i> Update your website seamlessly</li>
                            <li><i class="fas fa-arrow-up mr-2 text-[#0EA5E9]"></i> Add unlimited new pages</li>
                            <li><i class="fas fa-arrow-up mr-2 text-[#0EA5E9]"></i> Publish blog content</li>
                            <li><i class="fas fa-arrow-up mr-2 text-[#0EA5E9]"></i> Scale your hosting as traffic booms</li>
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
                        Host your website closer to your audience with data centers in <span class="font-bold text-gray-800">New York (USA)</span>, <span class="font-bold text-gray-800">London (UK)</span>, <span class="font-bold text-gray-800">Singapore</span>, and <span class="font-bold text-gray-800">Mumbai (India)</span>. A nearby location can help reduce latency and improve website responsiveness.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <span class="clay-pill px-6 py-2 text-sm font-bold text-gray-800">New York, USA</span>
                        <span class="clay-pill px-6 py-2 text-sm font-bold text-gray-800">London, UK</span>
                        <span class="clay-pill px-6 py-2 text-sm font-bold text-gray-800">Singapore</span>
                        <span class="clay-pill px-6 py-2 text-sm font-bold text-gray-800">Mumbai, India</span>
                    </div>
                </div>
                <div class="md:w-1/3 flex justify-center text-[#0EA5E9] opacity-20 relative z-10">
                    <i class="fas fa-globe-americas text-[12rem]"></i>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="py-24 relative z-10">
            <div class="max-w-6xl mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">What Our Customers Say</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">Real Websites. Real Experiences. See how the AI builder provides a useful starting point for everyone.</p>
                </div>
                
                <div class="grid md:grid-cols-3 gap-8 mb-16">
                    <div class="clay-card p-8 flex flex-col relative group">
                        <div class="text-yellow-400 mb-4 text-sm flex gap-1"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="text-gray-600 italic mb-6 leading-relaxed flex-grow">“I wanted a basic website for my business and didn't want to spend time learning how to code. The AI builder gave me a useful starting point, and I could make the changes I needed myself.”</p>
                        <div class="font-bold text-gray-900">Alex <span class="font-normal text-sm text-gray-500 block">Small Business Owner</span></div>
                    </div>
                    <div class="clay-card p-8 flex flex-col relative group">
                        <div class="text-yellow-400 mb-4 text-sm flex gap-1"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="text-gray-600 italic mb-6 leading-relaxed flex-grow">“The main advantage for me was having the website and hosting together. I could make updates without having to manage several different services.”</p>
                        <div class="font-bold text-gray-900">Priya <span class="font-normal text-sm text-gray-500 block">Freelancer</span></div>
                    </div>
                    <div class="clay-card p-8 flex flex-col relative group">
                        <div class="text-yellow-400 mb-4 text-sm flex gap-1"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="text-gray-600 italic mb-6 leading-relaxed flex-grow">“I used the builder to put together a simple portfolio site. The first version wasn't exactly what I wanted, but being able to edit the pages made it easy to adjust.”</p>
                        <div class="font-bold text-gray-900">Asim <span class="font-normal text-sm text-gray-500 block">Designer</span></div>
                    </div>
                </div>

                <div class="flex items-center justify-center gap-4 bg-white/40 rounded-full p-4 mx-auto max-w-sm clay-pill hover:scale-105 transition-transform cursor-pointer">
                    <div class="text-3xl font-black text-gray-900">4.8/5</div>
                    <div class="text-sm text-gray-600 leading-tight text-left">
                        <div class="text-yellow-400 flex gap-1 mb-1"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                        Based on verified customer reviews
                    </div>
                </div>
            </div>
        </section>

        <!-- Support & Contact Us -->
        <section class="py-24 bg-white/30 backdrop-blur-md relative z-10 border-t border-white/50">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Contact Our Team</h2>
                <p class="text-xl text-gray-600 mb-10 leading-relaxed max-w-2xl mx-auto">
                    Every project has unique requirements, and our team is here to help you choose the right solution. Whether you need hosting advice or migration assistance, we'll guide you every step of the way.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="mailto:support@cloudcarehost.com" class="clay-pill px-8 py-4 font-bold text-gray-800 text-lg flex items-center justify-center gap-3 hover:bg-white transition-colors"><i class="fas fa-envelope text-[#0EA5E9]"></i> support@cloudcarehost.com</a>
                    <button onclick="window.Tawk_API ? Tawk_API.toggle() : false" class="clay-btn px-8 py-4 text-lg flex items-center justify-center gap-3 hover:translate-y-[-2px] transition-transform"><i class="fas fa-comments"></i> 24/7 Live Chat</button>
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
                            'Does CloudCareHost provide hosting with its AI Website Builder?' => 'Yes. CloudCareHost combines AI website creation with hosting, allowing you to build, publish, and manage your website through the same platform.'
                        ];
                    @endphp
                    @foreach($faqs as $q => $a)
                    <details class="clay-card p-6 bg-white cursor-pointer group hover:border-[#0EA5E9] transition-colors">
                        <summary class="font-bold text-lg text-gray-900 list-none flex justify-between items-center outline-none">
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
                <h2 class="text-5xl md:text-6xl font-black text-gray-900 mb-8 tracking-tight">Build Your Website <br/> with AI Today</h2>
                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                    <a href="#plans" class="clay-btn px-12 py-5 text-xl text-white">Start Building with AI</a>
                    <a href="#plans" class="px-8 py-5 text-lg font-bold text-[#0EA5E9] hover:text-blue-800 transition-colors">View Plans <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

    </div>

    <!-- Smooth Additions for UI (JS for FAQs if needed, but styling here mimics static openness for simplicity or can be handled via Alpine/vanilla) -->
</x-user-layout>
