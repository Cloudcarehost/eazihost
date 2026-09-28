<x-user-layout>
    @section('title', 'About Us - cloudcarehost')
    @section('meta_description', 'Learn more about cloudcarehost – our mission, vision, and how we deliver secure, affordable, and reliable hosting solutions.')
    @section('meta_keywords', 'about cloudcarehost, web hosting company, hosting services, secure hosting')
    @section('meta_author', 'cloudcarehost')

    <style>
        .gradient-text {
            background: linear-gradient(135deg, #0EA5E9, #0284c7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .organic-shape {
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: morph 8s ease-in-out infinite both alternate;
        }

        @@keyframes morph {
            0% {
                border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            }

            100% {
                border-radius: 60% 40% 30% 70% / 60% 50% 40% 50%;
            }
        }

        .feature-card {
            transition: all 0.4s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px -10px rgba(14, 165, 233, 0.15);
            border-color: #0EA5E9;
        }

        .icon-box {
            transition: all 0.4s ease;
        }

        .feature-card:hover .icon-box {
            background: #0EA5E9;
            color: #ffffff;
            transform: scale(1.1) rotate(5deg);
        }

        .icon-box i {
            transition: all 0.4s ease;
        }

        .feature-card:hover .icon-box i {
            color: #ffffff !important;
        }

        /* Abstract blobs */
        .ambient-blobs {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }
    </style>

    <!-- 1. Hero Section -->
    <section
        class="bg-white relative flex flex-col items-center justify-center overflow-hidden pt-20 pb-16 md:pt-28 md:pb-24">
        <div class="ambient-blobs">
            <div class="absolute inset-0"
                style="background: radial-gradient(circle at top right, rgba(14,165,233,0.05), transparent 50%), radial-gradient(circle at bottom left, rgba(14,165,233,0.05), transparent 50%);">
            </div>
            <div
                class="absolute top-20 left-10 w-64 h-64 bg-sky-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob">
            </div>
            <div
                class="absolute top-20 right-10 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute -bottom-8 left-20 w-64 h-64 bg-cyan-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000">
            </div>
        </div>

        <div class="relative z-10 text-center px-6 max-w-5xl mx-auto">
            <h1 class="text-4xl md:text-5xl lg:text-7xl font-extrabold text-gray-900 mb-6 leading-tight font-poppins">
                About cloudcarehost
            </h1>
            <h2 class="text-2xl md:text-3xl text-gray-800 font-semibold mb-6">
                Hosting Built Around Your Digital Journey
            </h2>
            <p class="text-xl md:text-2xl text-gray-600 leading-relaxed max-w-3xl mx-auto mb-10">
                cloudcarehost provides fast, secure, and scalable hosting solutions for individuals, developers, and
                businesses. With reliable infrastructure and responsive support, we make hosting simpler so customers
                can focus on building and growing online.
            </p>
        </div>
    </section>

    <!-- 2. About & Technology -->
    <section class="bg-white py-20 relative overflow-hidden">
        <div class="ambient-blobs">
            <div
                class="absolute top-1/2 left-0 w-72 h-72 bg-sky-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob">
            </div>
            <div
                class="absolute bottom-0 right-1/4 w-80 h-80 bg-blue-50 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-2000">
            </div>
        </div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="relative">
                    <div class="organic-shape bg-sky-100 absolute inset-0 transform -translate-x-4 translate-y-4"></div>
                    <img src="{{ asset('images/cloudcarehost-vps-hero.webp') }}" alt="cloudcarehost Technology"
                        class="relative z-10 rounded-3xl shadow-2xl w-full object-cover aspect-video"
                        onerror="this.src='https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&q=80&w=1000';">
                </div>
                <div>
                    <h2 class="text-sm font-bold tracking-widest text-sky-600 uppercase mb-3">Technology & Support</h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 font-poppins leading-tight">Technology
                        You Can Rely On. Support You Can Count On.</h3>
                    <div class="space-y-4 text-lg text-gray-600">
                        <p>
                            cloudcarehost delivers reliable hosting built for businesses, developers, and websites that
                            need consistent performance. Our infrastructure is designed with speed, security, and
                            scalability in mind, backed by responsive support when it matters most.
                        </p>
                        <p>
                            With data centers in <strong>New York, London, Singapore, and Mumbai</strong>, cloudcarehost
                            helps businesses deploy websites and applications closer to their audiences for reliable
                            connectivity and lower latency.
                        </p>
                        <div class="mt-8">
                            <img src="{{ asset('images/cloudcarehost-global-data-centers.webp') }}" srcset="{{ asset('images/cloudcarehost-global-data-centers.webp') }} 707w, {{ asset('images/cloudcarehost-global-data-centers@2x.webp') }} 1414w" sizes="(min-width: 1024px) 560px, 92vw" alt="CloudCareHost data centers in New York, London, Mumbai, and Singapore" title="CloudCareHost Global Data Centers" loading="lazy" decoding="async"
                                width="707" height="353" class="w-full max-w-[707px] h-auto">
                        </div>
                        <p>
                            We combine modern infrastructure with customer-focused support to give every website a
                            dependable foundation to grow online.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Our Mission -->
    <section class="bg-white py-24 relative overflow-hidden">
        <div class="ambient-blobs">
            <div
                class="absolute top-0 right-10 w-96 h-96 bg-cyan-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob">
            </div>
        </div>
        <div class="container max-w-5xl mx-auto px-4 text-center relative z-10">
            <h2 class="text-sm font-bold tracking-widest text-sky-600 uppercase mb-3">Our Mission</h2>
            <h3 class="text-3xl md:text-5xl font-bold text-gray-900 mb-8 font-poppins">Empowering Ideas to Grow Without
                Limits</h3>

            <div class="bg-white rounded-3xl p-8 md:p-12 shadow-xl border border-gray-100 relative">
                <div
                    class="absolute top-0 right-0 -mt-6 -mr-6 w-24 h-24 bg-sky-50 rounded-full z-0 flex items-center justify-center">
                    <i class="fas fa-rocket text-4xl text-sky-400 opacity-50"></i>
                </div>
                <div class="relative z-10 space-y-6 text-xl text-gray-700 leading-relaxed text-left md:text-center">
                    <p>
                        At cloudcarehost, our mission is simple: <strong>make reliable hosting accessible, effortless,
                            and ready for growth.</strong>
                    </p>
                    <p>
                        We combine dependable infrastructure, strong security, transparent solutions, and genuine human
                        support to take the complexity out of hosting.
                    </p>
                    <p>
                        From a first website to a growing digital business, we’re here to provide the technology and
                        confidence needed to build, grow, and move forward.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. What Do You Get? -->
    <section class="bg-white py-24 relative overflow-hidden text-gray-900">
        <div class="ambient-blobs">
            <div class="absolute inset-0"
                style="background: radial-gradient(circle at center, rgba(14,165,233,0.03), transparent 70%);"></div>
            <div
                class="absolute top-10 left-1/4 w-80 h-80 bg-sky-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob">
            </div>
            <div
                class="absolute bottom-10 right-1/3 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-2000">
            </div>
        </div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-6 font-poppins text-gray-900">What Do You Get?</h2>
                <p class="text-lg text-gray-600">
                    With cloudcarehost, hosting comes with more than server space. Customers get dependable
                    infrastructure, transparent pricing, strong security, and real human support whenever help is
                    needed.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div
                    class="bg-white border border-gray-100 shadow-sm hover:shadow-xl p-8 rounded-3xl transition-all duration-300">
                    <div
                        class="w-14 h-14 bg-sky-100 text-sky-600 rounded-2xl flex items-center justify-center mb-6 text-2xl">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">24/7 Expert Human Support</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Get help from real hosting experts, not chatbots. Our support team is available 24/7 to answer
                        questions, troubleshoot issues, and help keep your website running smoothly.
                    </p>
                </div>
                <!-- Card 2 -->
                <div
                    class="bg-white border border-gray-100 shadow-sm hover:shadow-xl p-8 rounded-3xl transition-all duration-300">
                    <div
                        class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 text-2xl">
                        <i class="fas fa-server"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Reliable Uptime</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Keep your website available when your customers need it. Our hosting infrastructure is built for
                        consistent performance and dependable uptime.
                    </p>
                </div>
                <!-- Card 3 -->
                <div
                    class="bg-white border border-gray-100 shadow-sm hover:shadow-xl p-8 rounded-3xl transition-all duration-300">
                    <div
                        class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6 text-2xl">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Fast Hosting Infrastructure</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Built for speed with modern SSD and NVMe storage, performance-focused infrastructure, and
                        technologies designed to keep websites and applications responsive.
                    </p>
                </div>
                <!-- Card 4 -->
                <div
                    class="bg-white border border-gray-100 shadow-sm hover:shadow-xl p-8 rounded-3xl transition-all duration-300">
                    <div
                        class="w-14 h-14 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center mb-6 text-2xl">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Security Built In</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Protect your website with security-focused hosting features designed to safeguard your data,
                        reduce common risks, and provide a safer hosting environment.
                    </p>
                </div>
                <!-- Card 5 -->
                <div
                    class="bg-white border border-gray-100 shadow-sm hover:shadow-xl p-8 rounded-3xl transition-all duration-300">
                    <div
                        class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mb-6 text-2xl">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Hassle-Free Migration</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Moving to cloudcarehost does not have to be complicated. Our migration assistance helps transfer
                        websites with minimal disruption, so getting started is simple.
                    </p>
                </div>
                <!-- Card 6 -->
                <div
                    class="bg-white border border-gray-100 shadow-sm hover:shadow-xl p-8 rounded-3xl transition-all duration-300">
                    <div
                        class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 text-2xl">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Transparent Pricing</h3>
                    <p class="text-gray-600 leading-relaxed">
                        What you see is what you pay. cloudcarehost believes in clear, straightforward pricing with no
                        hidden costs or unexpected charges.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. What Defines Us -->
    <section class="bg-white py-24 relative overflow-hidden">
        <div class="ambient-blobs">
            <div class="absolute inset-0"
                style="background: radial-gradient(circle at bottom right, rgba(14,165,233,0.04), transparent 50%);">
            </div>
            <div
                class="absolute top-1/4 right-0 w-72 h-72 bg-sky-100 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob">
            </div>
        </div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-sm font-bold tracking-widest text-sky-600 uppercase mb-3">What Defines cloudcarehost?
                </h2>
                <h3 class="text-3xl md:text-5xl font-bold text-gray-900 mb-6 font-poppins">Hosting Built to Keep Up With
                    You</h3>
                <p class="text-lg text-gray-600">
                    Your hosting should support your growth, not stand in its way. cloudcarehost provides flexible
                    hosting solutions built to handle everything from a new website to growing businesses and demanding
                    applications.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">
                <div
                    class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 feature-card flex items-start gap-6">
                    <div
                        class="w-16 h-16 rounded-full bg-sky-100 flex items-center justify-center text-sky-500 text-2xl flex-shrink-0 icon-box">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold text-gray-900 mb-3">Performance That Keeps You Moving</h4>
                        <p class="text-gray-600 leading-relaxed">Modern infrastructure, SSD and NVMe storage, and
                            performance-focused technologies help websites load faster and run smoothly.</p>
                    </div>
                </div>

                <div
                    class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 feature-card flex items-start gap-6">
                    <div
                        class="w-16 h-16 rounded-full bg-sky-100 flex items-center justify-center text-sky-500 text-2xl flex-shrink-0 icon-box">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold text-gray-900 mb-3">Security You Can Count On</h4>
                        <p class="text-gray-600 leading-relaxed">From SSL protection to server-level security,
                            cloudcarehost takes a proactive approach to protecting websites, applications, and data.</p>
                    </div>
                </div>

                <div
                    class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 feature-card flex items-start gap-6">
                    <div
                        class="w-16 h-16 rounded-full bg-sky-100 flex items-center justify-center text-sky-500 text-2xl flex-shrink-0 icon-box">
                        <i class="fas fa-magic"></i>
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold text-gray-900 mb-3">Hosting Made Simpler</h4>
                        <p class="text-gray-600 leading-relaxed">Powerful hosting does not have to feel complicated.
                            Easy-to-use tools, familiar control panels, and expert assistance make managing websites
                            straightforward.</p>
                    </div>
                </div>

                <div
                    class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 feature-card flex items-start gap-6">
                    <div
                        class="w-16 h-16 rounded-full bg-sky-100 flex items-center justify-center text-sky-500 text-2xl flex-shrink-0 icon-box">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold text-gray-900 mb-3">People Behind the Support</h4>
                        <p class="text-gray-600 leading-relaxed">When you need help, you get real people, not chatbots.
                            Our expert support team is available 24/7 to help customers solve problems and get the most
                            from their hosting.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Core Values -->
    <section class="bg-white py-24 relative overflow-hidden">
        <div class="ambient-blobs">
            <div class="absolute inset-0"
                style="background: radial-gradient(circle at top left, rgba(14,165,233,0.03), transparent 60%);"></div>
            <div
                class="absolute bottom-10 left-10 w-64 h-64 bg-cyan-50 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob">
            </div>
        </div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 font-poppins">The Core Values We Live By
                </h2>
                <p class="text-lg text-gray-600">
                    Our values shape how we build our services, support our customers, and grow as a company.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Value 1 -->
                <div class="text-center p-6 feature-card rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div
                        class="w-20 h-20 mx-auto bg-sky-50 rounded-full flex items-center justify-center text-sky-500 text-3xl mb-6 icon-box">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Customer First</h3>
                    <p class="text-gray-600">We listen, understand, and put customer needs at the heart of what we do.
                    </p>
                </div>
                <!-- Value 2 -->
                <div class="text-center p-6 feature-card rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div
                        class="w-20 h-20 mx-auto bg-sky-50 rounded-full flex items-center justify-center text-sky-500 text-3xl mb-6 icon-box">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Reliability</h3>
                    <p class="text-gray-600">We believe trust is built through consistency. From our infrastructure to
                        our support, we strive to deliver an experience customers can depend on.</p>
                </div>
                <!-- Value 3 -->
                <div class="text-center p-6 feature-card rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div
                        class="w-20 h-20 mx-auto bg-sky-50 rounded-full flex items-center justify-center text-sky-500 text-3xl mb-6 icon-box">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Integrity</h3>
                    <p class="text-gray-600">We keep things clear, honest, and transparent. No unnecessary complexity,
                        no misleading promises, and no hidden costs.</p>
                </div>
                <!-- Value 4 -->
                <div class="text-center p-6 feature-card rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div
                        class="w-20 h-20 mx-auto bg-sky-50 rounded-full flex items-center justify-center text-sky-500 text-3xl mb-6 icon-box">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Innovation</h3>
                    <p class="text-gray-600">Technology keeps moving, and so do we. We continually look for better ways
                        to improve performance, security, and the hosting experience.</p>
                </div>
                <!-- Value 5 -->
                <div class="text-center p-6 feature-card rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div
                        class="w-20 h-20 mx-auto bg-sky-50 rounded-full flex items-center justify-center text-sky-500 text-3xl mb-6 icon-box">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Teamwork</h3>
                    <p class="text-gray-600">Great experiences come from great teams. We value collaboration, shared
                        knowledge, and respect in everything we do.</p>
                </div>
                <!-- Value 6 -->
                <div class="text-center p-6 feature-card rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div
                        class="w-20 h-20 mx-auto bg-sky-50 rounded-full flex items-center justify-center text-sky-500 text-3xl mb-6 icon-box">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Care</h3>
                    <p class="text-gray-600">Care is more than part of our name. It is how we work. We care about our
                        customers, their websites, their businesses, and the experience they have with us.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Our Commitment -->
    <section class="bg-white py-24 relative overflow-hidden">
        <div class="ambient-blobs">
            <div class="absolute inset-0"
                style="background: radial-gradient(circle at center, rgba(14,165,233,0.06), transparent 70%);"></div>
            <div
                class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[30rem] h-[30rem] bg-sky-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob">
            </div>
        </div>
        <div class="container max-w-4xl mx-auto px-4 text-center relative z-10">
            <h2 class="text-sm font-bold tracking-widest text-sky-600 uppercase mb-3">Our Commitment</h2>
            <h3 class="text-3xl md:text-5xl font-bold text-gray-900 mb-8 font-poppins leading-tight">Here When You
                Build. <br class="hidden md:block">Ready When You Grow.</h3>

            <div class="text-lg md:text-xl text-gray-600 leading-relaxed space-y-6">
                <p>
                    cloudcarehost is committed to providing the reliable infrastructure, security, performance, and
                    human support customers need to build with confidence.
                </p>
                <p>
                    As technology changes and businesses grow, we continue to improve our services to stay ready for
                    what comes next. Your website has a future. Your hosting should be ready for it.
                </p>
            </div>
        </div>
    </section>

    <!-- 8. CTA -->
    <section class="py-20 bg-white relative">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div
                class="bg-gradient-to-r from-sky-500 to-blue-600 rounded-3xl p-10 md:p-16 text-center text-white shadow-2xl relative overflow-hidden">
                <div
                    class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full transform translate-x-1/3 -translate-y-1/3">
                </div>
                <div
                    class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-10 rounded-full transform -translate-x-1/3 translate-y-1/3">
                </div>

                <h2 class="text-3xl md:text-5xl font-bold mb-8 font-poppins relative z-10">Build With Confidence. <br
                        class="hidden sm:block">Grow With cloudcarehost.</h2>
                <a href="{{ route('hosting.index') }}"
                    class="inline-block bg-white text-sky-600 font-bold text-lg py-4 px-10 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 relative z-10">
                    Explore Hosting Plans
                </a>
            </div>
        </div>
    </section>

    @push('schema')
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@type": "Organization",
          "name": "cloudcarehost",
          "url": "{{ url('/') }}",
          "logo": "{{ asset('images/cloudcarehost-logo.jpeg') }}",
          "description": "cloudcarehost provides fast, secure, and scalable hosting solutions for individuals, developers, and businesses.",
          "contactPoint": {
            "@@type": "ContactPoint",
            "telephone": "+91 8788217891",
            "contactType": "customer support"
          }
        }
        </script>
    @endpush
</x-user-layout>