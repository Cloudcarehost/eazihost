<x-user-layout>
    <!-- Hero Section -->
    <section class="bg-black bg-[#101010] relative h-screen flex items-center"
        style="background-image: url('{{ asset('images/hero-bg.webp') }}')">
        <!-- Overlay -->
        

        <!-- Left Content -->
        <div class="relative z-10 px-6 md:px-16 max-w-3xl text-left">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-snug">
                All-in-One Software Solutions & Support
            </h1>
            <p class="text-lg md:text-xl text-white mb-8">
                Websites, mobile apps, enterprise systems end-to-end development and 24/7 support to help your business grow.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{route('contact') }}"
                    class="btn-accent inline-block text-white px-6 py-4 font-medium rounded-lg shadow-lg transition-colors text-center">
                    Get a Free Quote
                </a>
                <a href="#products"
                    class="inline-block bg-transparent border-2 border-white text-white hover:bg-white hover:text-orange-600 px-6 py-4 font-medium rounded-lg shadow-lg transition-colors text-center">
                    Explore Products
                </a>
            </div>
        </div>
    </section>

    <!-- Services Snapshot Section -->
    <section id="services" class="bg-black bg-[#101010] py-20">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center mb-4 text-white">Our Services</h2>
            <p class="text-gray-400 text-lg text-center max-w-2xl mx-auto mb-12">From quick websites to enterprise-grade applications we deliver reliable, maintainable solutions.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Service 1: Web Development -->
                <div class="dark-card rounded-xl overflow-hidden transition-all p-6">
                    <div class="w-16 h-16 bg-orange-500/20 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-laptop-code text-orange-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">Web Development</h3>
                    <ul class="text-gray-400 space-y-2">
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">CMS Development (WordPress)</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Customizable content management systems using WordPress for easy content updates and management.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Progressive Web Apps (PWAs)</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Web apps that function like native mobile applications with offline capabilities and push notifications.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Web Application Development</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Custom web applications tailored to your business needs with modern frameworks and technologies.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">UI/UX Design & Prototyping</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Creating intuitive user interfaces and interactive prototypes to ensure optimal user experience.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Website Redesign & Optimization</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Modernizing existing websites for better performance, user experience, and conversion rates.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Landing Page Development</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                High-converting single-page websites for marketing campaigns and product launches.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">API Development & Integration</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Building and connecting APIs for seamless data exchange between different systems and platforms.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">SEO & Speed Optimization</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Improving search visibility and website loading speed for better rankings and user retention.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Maintenance & Security Updates</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Ongoing website updates, monitoring, and security patches to keep your site secure and up-to-date.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Membership & Subscription Sites</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Websites with user accounts, subscription plans, and paywalls for recurring revenue models.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Payment Gateway Integration</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Secure integration of payment processors like Stripe, PayPal, and other payment gateways.
                            </div>
                        </li>
                        <li class="service-item flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                            <span>& many more ...</span>
                        </li>
                    </ul>
                </div>

                <!-- Service 2: Mobile Apps -->
                <div class="dark-card rounded-xl overflow-hidden transition-all p-6">
                    <div class="w-16 h-16 bg-purple-500/20 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-mobile-alt text-purple-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">Mobile Apps</h3>
                    <ul class="text-gray-400 space-y-2">
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Enterprise Mobility Solutions</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Secure, company-internal apps for field service, sales teams, inventory management, and internal communications.
                            </div>
                        </li>
                         <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">E-Commerce & Retail Apps</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Feature-rich shopping apps with product catalogs, secure payment gateways, wish lists, and push notifications.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">On-Demand Service Apps</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Connect users with service providers for transportation, food delivery, home services, and more.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Health & Fitness Apps</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Applications for workout planning, activity tracking, diet monitoring, and telemedicine consultations.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Push Notifications & In-App Messaging</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Engage users with timely alerts and in-app communication features to improve retention and engagement.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Android App Development</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                High-performance apps built specifically for Android to leverage the full potential of the platform.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">iOS App Development</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                High-performance apps built specifically for iOS to leverage the full potential of the platform.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Cross-Platform App Development</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Build for both iOS and Android from a single codebase using frameworks like Flutter or React Native, reducing cost and time.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">UI/UX Design for Mobile</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Creating intuitive and engaging mobile-specific user experiences with optimized touch interactions.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">App Redesign & Modernization</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Update the UI/UX of your existing app to meet modern standards and improve user engagement.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">App Integration with Backend Systems</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Connect your mobile app to existing enterprise software like ERPs, CRMs, or custom databases for real-time data sync.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">App Support & Maintenance</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Ongoing services including bug fixes, performance updates, OS compatibility patches, and feature enhancements.
                            </div>
                        </li>
                        <li class="service-item flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                            <span>& many more ...</span>
                        </li>
                    </ul>
                </div>

                <!-- Service 3: Enterprise Solutions -->
                <div class="dark-card rounded-xl overflow-hidden transition-all p-6">
                    <div class="w-16 h-16 bg-orange-500/20 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-building text-orange-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">Enterprise Solutions</h3>
                    <ul class="text-gray-400 space-y-2">
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Custom Software Development</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                We build software from the ground up, tailored to solve your unique business challenges that cannot be addressed by off-the-shelf products.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">SaaS (Software as a Service) Applications</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                We help you build, launch, and manage your own cloud-based software product that customers access via subscription.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">ERP & CRM Systems</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Integrated systems for resource planning and customer relationship management to streamline business operations.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Legacy System Modernization</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                We take your old, outdated software and rebuild it on modern, secure platforms to reduce costs and unlock new capabilities.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Integration with Third-party Systems</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Connect your systems with external services and platforms to create seamless workflows and data exchange.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Customer Portal Development</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                A secure, branded website where your customers can access self-service features, reducing support burden.
                            </div>
                        </li>
                        <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">Supply Chain Management (SCM) Systems</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                End-to-end visibility and control over materials, information, and finances across your supply chain.
                            </div>
                        </li>
                         <li class="service-item">
                            <div class="flex items-start">
                                <div class="tooltip cursor-pointer mt-1 mr-2">
                                    <i class="fas fa-chevron-down text-green-500 text-sm dropdown-toggle"></i>
                                </div>
                                <span class="service-title flex-1">API Integrations</span>
                            </div>
                            <div class="dropdown-content text-sm text-gray-500 mt-2 pl-4 border-l-2 border-green-500">
                                Bridges that allow different software applications to talk to each other for seamless data sharing.
                            </div>
                        </li>
                        <li class="service-item flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                            <span>& many more...</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="dark-card rounded-xl overflow-hidden transition-all p-6">
                    <div class="w-16 h-16 bg-yellow-500/20 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-headset text-yellow-400 text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold mb-3 text-white">Support & Maintenance</h4>
                    <p class="text-gray-400">24/7 support, regular updates, performance optimization and emergency fixes.</p>
                </div>
                    <div class="text-center mt-16">
                        <a href="{{ route('contact') }}"
                        class="btn-accent inline-block text-white font-semibold py-3 px-8 rounded-lg shadow-lg transition-colors">
                            Contact US
                        </a>
                    </div>
                
            </div>
        </div>
    </section>
    <!-- Products Section -->
    {{-- <section id="products" class="bg-black bg-[#101010] py-20">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center mb-4 text-white">Our Ready-to-Use Products</h2>
                <p class="text-gray-400 text-lg text-center max-w-2xl mx-auto">
                    Along with custom solutions, we also offer ready-to-use products to help businesses save time and scale faster.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8">
                <!-- Product 1 -->
                <div class="dark-card rounded-xl overflow-hidden transition-all hover:shadow-xl">
                    <div class="p-6">
                        <div class="flex items-start mb-4">
                            <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center text-orange-400 mr-4 flex-shrink-0">
                                <i class="fas fa-chart-line text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white mb-2">Business Management System (ERP/CRM)</h3>
                                <p class="text-gray-400 mb-3">Manage sales, inventory, customers, and finances in one place</p>
                                <div class="mb-4">
                                    <h4 class="font-semibold text-white mb-2">Key Features:</h4>
                                    <ul class="text-gray-400 space-y-1">
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Comprehensive Dashboard</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Advanced Reporting & Analytics</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Multi-user Support with Role-based Access</span>
                                        </li>
                                    </ul>
                                </div>
                                <p class="text-sm text-gray-500"><strong class="text-gray-300">Target Audience:</strong> Small & medium businesses</p>
                            </div>
                        </div>
                        <a href="#" class="btn-accent inline-block text-white px-4 py-2 rounded-lg font-medium transition-colors">Book a Demo</a>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="dark-card rounded-xl overflow-hidden transition-all hover:shadow-xl">
                    <div class="p-6">
                        <div class="flex items-start mb-4">
                            <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center text-purple-400 mr-4 flex-shrink-0">
                                <i class="fas fa-shopping-cart text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white mb-2">E-Commerce Platform</h3>
                                <p class="text-gray-400 mb-3">Ready-to-launch online store platform</p>
                                <div class="mb-4">
                                    <h4 class="font-semibold text-white mb-2">Key Features:</h4>
                                    <ul class="text-gray-400 space-y-1">
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Complete Product Catalog Management</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Shopping Cart & Checkout System</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Payment Gateway Integration</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Shipping & Logistics Integration</span>
                                        </li>
                                    </ul>
                                </div>
                                <p class="text-sm text-gray-500"><strong class="text-gray-300">Target Audience:</strong> Retailers & startups</p>
                            </div>
                        </div>
                        <a href="#" class="btn-accent inline-block text-white px-4 py-2 rounded-lg font-medium transition-colors">Get Started</a>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="dark-card rounded-xl overflow-hidden transition-all hover:shadow-xl">
                    <div class="p-6">
                        <div class="flex items-start mb-4">
                            <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center text-orange-400 mr-4 flex-shrink-0">
                                <i class="fas fa-headset text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white mb-2">Support & Ticketing System</h3>
                                <p class="text-gray-400 mb-3">Helpdesk/ticketing solution for businesses</p>
                                <div class="mb-4">
                                    <h4 class="font-semibold text-white mb-2">Key Features:</h4>
                                    <ul class="text-gray-400 space-y-1">
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Comprehensive Ticket Tracking</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>SLA Management</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Multi-channel Support (Email/Chat/Phone)</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Knowledge Base Integration</span>
                                        </li>
                                    </ul>
                                </div>
                                <p class="text-sm text-gray-500"><strong class="text-gray-300">Target Audience:</strong> Service providers, IT companies</p>
                            </div>
                        </div>
                        <a href="#" class="btn-accent inline-block text-white px-4 py-2 rounded-lg font-medium transition-colors">Request Demo</a>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="dark-card rounded-xl overflow-hidden transition-all hover:shadow-xl">
                    <div class="p-6">
                        <div class="flex items-start mb-4">
                            <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center text-green-400 mr-4 flex-shrink-0">
                                <i class="fas fa-puzzle-piece text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white mb-2">Custom Add-Ons & Modules</h3>
                                <p class="text-gray-400 mb-3">Extend functionality with specialized modules</p>
                                <div class="mb-4">
                                    <h4 class="font-semibold text-white mb-2">Available Modules:</h4>
                                    <ul class="text-gray-400 space-y-1">
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>HR Management System</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Payroll Processing</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Attendance Tracking</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                            <span>Blogging & CMS Tools</span>
                                        </li>
                                    </ul>
                                </div>
                                <p class="text-sm text-gray-500"><strong class="text-gray-300">Target Audience:</strong> Businesses needing specialized functionality</p>
                            </div>
                        </div>
                        <a href="#" class="btn-accent inline-block text-white px-4 py-2 rounded-lg font-medium transition-colors">Explore Modules</a>
                    </div>
                </div>
            </div>

            <!-- Products CTA -->
            <div class="text-center mt-12">
                <a href="#contact"
                    class="btn-accent inline-block text-white px-8 py-4 rounded-lg font-semibold shadow-lg transition-colors">
                    Book a Full Product Walkthrough
                </a>
                <p class="text-gray-500 mt-4">Explore how our products can transform your business operations</p>
            </div>
        </div>
    </section> --}}

    <!-- Why Choose Us Section -->
    <section class="bg-black bg-[#101010] py-20">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center mb-4 text-white">Why Choose Us</h2>
            <p class="text-gray-400 text-lg text-center max-w-2xl mx-auto mb-12">We're committed to delivering exceptional value and results</p>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-center">
                <div class="dark-card rounded-xl p-6 transition-all">
                    <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center text-orange-400 mx-auto mb-4">
                        <i class="fas fa-layer-group text-lg"></i>
                    </div>
                    <h5 class="font-bold mb-2 text-lg text-white">End-to-End Solutions</h5>
                    <p class="text-gray-400">Idea → Design → Build → Deploy → Support</p>
                </div>
                <div class="dark-card rounded-xl p-6 transition-all">
                    <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center text-purple-400 mx-auto mb-4">
                        <i class="fas fa-users text-lg"></i>
                    </div>
                    <h5 class="font-bold mb-2 text-lg text-white">Skilled Team</h5>
                    <p class="text-gray-400">Full-stack developers, mobile engineers & ops experts</p>
                </div>
                <div class="dark-card rounded-xl p-6 transition-all">
                    <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center text-orange-400 mx-auto mb-4">
                        <i class="fas fa-tag text-lg"></i>
                    </div>
                    <h5 class="font-bold mb-2 text-lg text-white">Transparent Pricing</h5>
                    <p class="text-gray-400">No hidden fees, predictable costs and clear estimates</p>
                </div>
                <div class="dark-card rounded-xl p-6 transition-all">
                    <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center text-green-400 mx-auto mb-4">
                        <i class="fas fa-headset text-lg"></i>
                    </div>
                    <h5 class="font-bold mb-2 text-lg text-white">24/7 Support</h5>
                    <p class="text-gray-400">Real people, fast response, SLA options</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio / Case Studies -->
    <section id="portfolio" class="bg-black bg-[#101010] py-20">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center mb-4 text-white">Selected Work</h2>
            <p class="text-gray-400 text-lg text-center max-w-2xl mx-auto mb-12">Real projects that delivered measurable results</p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="dark-card rounded-xl overflow-hidden transition-all duration-300 h-full flex flex-col">
                    <div class="h-64 overflow-hidden flex items-center justify-center" style="background: rgba(30, 41, 59, 0.8);">
                        <img src="{{ asset('images/portfolio-1.webp') }}" 
                            alt="E-Commerce Revamp" 
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-grow">
                        <h3 class="text-xl font-bold text-white mb-3">E-Commerce Revamp</h3>
                        <p class="text-gray-400 mb-4 leading-relaxed">
                            Migrated a legacy store to a modern platform, improved load time by 60% and increased conversion.
                        </p>
                        <div class="flex items-center text-sm text-green-400 font-medium">
                            <i class="fas fa-chart-line mr-2"></i>
                            <span>45% increase in sales</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="dark-card rounded-xl overflow-hidden transition-all duration-300 h-full flex flex-col">
                    <div class="h-64 overflow-hidden flex items-center justify-center" style="background: rgba(30, 41, 59, 0.8);">
                        <img src="{{ asset('images/portfolio-2.webp') }}" 
                            alt="Mobile Field App" 
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-grow">
                        <h3 class="text-xl font-bold text-white mb-3">Mobile Field App</h3>
                        <p class="text-gray-400 mb-4 leading-relaxed">
                            Built an Android app for field technicians that reduced reporting time by 50%.
                        </p>
                        <div class="flex items-center text-sm text-orange-400 font-medium">
                            <i class="fas fa-clock mr-2"></i>
                            <span>50% faster reporting</span>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="dark-card rounded-xl overflow-hidden transition-all duration-300 h-full flex flex-col">
                    <div class="h-64 overflow-hidden flex items-center justify-center" style="background: rgba(30, 41, 59, 0.8);">
                        <img src="{{ asset('images/portfolio-3.webp') }}" 
                            alt="ERP Implementation" 
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-grow">
                        <h3 class="text-xl font-bold text-white mb-3">ERP Implementation</h3>
                        <p class="text-gray-400 mb-4 leading-relaxed">
                            Implemented ERP for a retailer, centralized inventory and reporting across stores.
                        </p>
                        <div class="flex items-center text-sm text-purple-400 font-medium">
                            <i class="fas fa-cogs mr-2"></i>
                            <span>Streamlined operations</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

    <!-- Testimonials Section -->
    {{-- <section class="bg-black bg-[#101010] py-20">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center mb-4 text-white">What Our Clients Say</h2>
            <p class="text-gray-400 text-lg text-center max-w-2xl mx-auto mb-12">Hear from businesses that have transformed with our solutions</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="dark-card rounded-xl p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-orange-500/20 rounded-full flex items-center justify-center text-orange-400 mr-4">
                            <i class="fas fa-user text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white">Sarah Johnson</h4>
                            <p class="text-gray-500 text-sm">CEO, TechSolutions Inc.</p>
                        </div>
                    </div>
                    <p class="text-gray-400 italic">"Their team delivered an exceptional e-commerce platform that increased our online sales by 45% within three months."</p>
                </div>

                <!-- Testimonial 2 -->
                <div class="dark-card rounded-xl p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-full flex items-center justify-center text-purple-400 mr-4">
                            <i class="fas fa-user text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white">Michael Chen</h4>
                            <p class="text-gray-500 text-sm">Operations Manager, RetailPlus</p>
                        </div>
                    </div>
                    <p class="text-gray-400 italic">"The custom ERP system streamlined our operations and reduced manual work by 60%. Their support team is always responsive."</p>
                </div>

                <!-- Testimonial 3 -->
                <div class="dark-card rounded-xl p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-orange-500/20 rounded-full flex items-center justify-center text-orange-400 mr-4">
                            <i class="fas fa-user text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white">Emily Rodriguez</h4>
                            <p class="text-gray-500 text-sm">Marketing Director, GrowthLabs</p>
                        </div>
                    </div>
                    <p class="text-gray-400 italic">"Our new mobile app has significantly improved customer engagement. The development process was smooth and collaborative."</p>
                </div>
            </div>
        </div>
    </section> --}}

    <!-- Pricing Snapshot -->
    <section id="pricing" class="bg-black bg-[#101010] py-20">
        <div class="container max-w-6xl mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold font-montserrat mb-4 text-white">Pricing (Starting Ranges)</h2>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-8">Transparent starting ranges to help you estimate budget, custom quotes available for every project. (Final price depends on scope & integrations.)</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Website -->
                <div class="dark-card rounded-xl p-6 transition-all">
                    <div class="w-16 h-16 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-laptop-code text-orange-400 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-2 text-white">Website</h3>
                    <p class="text-gray-400 mb-4">Starting from <strong class="text-2xl text-orange-400">$60</strong></p>

                    <ul class="text-sm text-gray-400 text-left space-y-2 mb-4">
                        <li><strong class="text-gray-300">Single static page</strong> —> <span class="font-semibold">$60</span> (simple brochure / promo page)</li>
                        <li><strong class="text-gray-300">Landing + up to 5 pages</strong> —> <span class="font-semibold">$150</span> (includes basic responsive design and simple contact form)</li>
                        <li><strong class="text-gray-300">Additional pages</strong> —> <span class="font-semibold">$15</span> / page (content-ready)</li>
                        <li><strong class="text-gray-300">Functionalities / API or backend</strong> —> depends on complexity. (Examples: user auth, payments, CMS, integrations)</li>
                    </ul>

                    <p class="text-xs text-gray-500 mb-4">Note: listed numbers are starting prices for straightforward projects. Complex design, integrations, eCommerce, or custom backend raise the scope and price.</p>

                    <div class="flex gap-3 justify-center sticky-bottom">
                        <button class="quote-btn btn-website text-white px-6 py-2 rounded-lg font-semibold" data-type="website">Get a Quote</button>
                    </div>
                </div>

                <!-- Mobile App -->
                <div class="dark-card rounded-xl p-6 transition-all">
                    <div class="w-16 h-16 bg-purple-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mobile-alt text-purple-400 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-2 text-white">Mobile App</h3>
                    <p class="text-gray-400 mb-4">Example starting ranges</p>

                    <ul class="text-sm text-gray-400 text-left space-y-2 mb-4 mt-8">
                        <li><strong class="text-gray-300">Starter / PWA / Basic MVP</strong> —> <span class="font-semibold">$1,800 – $6,000</span><br><span class="text-xs text-gray-500">(Simple UI, static content, minimal backend or none)</span></li>
                        <li><strong class="text-gray-300">Standard App</strong> —> <span class="font-semibold">$6,000 – $40,000</span><br><span class="text-xs text-gray-500">(Native or cross-platform, basic backend, auth, payments)</span></li>
                        <li><strong class="text-gray-300">Complex / Feature-rich</strong> —> <span class="font-semibold">From $40,000+</span><br><span class="text-xs text-gray-500">(Integrations, real-time features, custom infrastructure)</span></li>
                    </ul>

                    <p class="text-xs text-gray-500 mt-14 mb-4">We recommend defining core features first, we can then provide a scoped quote. Maintenance and app store publishing are priced separately.</p>

                    <div class="flex gap-3 justify-center sticky-bottom">
                        <button class="quote-btn btn-website text-white px-6 py-2 rounded-lg font-semibold" data-type="mobile-app">Get a Quote</button>
                    </div>
                </div>

                <!-- Enterprise -->
                <div class="dark-card rounded-xl p-6 transition-all">
                    <div class="w-16 h-16 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-building text-orange-400 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-2 text-white">Enterprise Software</h3>
                    <p class="text-gray-400 mb-4">Custom pricing —> Request a tailored quote</p>

                    <ul class="text-sm text-gray-400 text-left space-y-2 mt-2 ">
                        <li><strong class="text-gray-300">Discovery Phase</strong> —> structured pre-project consultation to define scope, architecture, and budget accurately.</li>
                        <li><strong class="text-gray-300">Why quotes only?</strong> Enterprise projects vary widely (integrations, compliance, scale, security, etc.).</li>
                        <li><strong class="text-gray-300">Typical range</strong> —> projects can start from tens of thousands and scale with complexity.</li>
                        <li class="text-xs mt-16 text-gray-500">Learn more about global software pricing trends <a href="https://decode.agency/article/software-development-costs/" target="_blank" class="text-orange-400 underline">here</a>.</li>
                    </ul>

                    <div class="flex gap-3 justify-center sticky-bottom mt-4">
                        <button class="quote-btn btn-website text-white px-6 py-2 rounded-lg font-semibold" data-type="enterprise">Get a Quote</button>
                    </div>
                </div>
            </div>

            <div class="mt-12">
                 <button class="quote-btn btn-accent text-white px-8 py-4 rounded-lg font-semibold shadow-lg transition-colors" data-type="custom">
                Request a Custom Estimate
            </button>
            </div>
        </div>
    </section>

    <!-- Quote Request Modal (replace existing modal markup) -->
    <div id="quoteModal" class="modal-overlay" aria-hidden="true">
    <div class="modal-content rounded-2xl shadow-xl max-w-md w-full mx-4" style="background: rgba(30, 41, 59, 0.95); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1rem;">
        <div class="p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 id="modalTitle" class="text-xl font-bold text-white">Get a Quote</h3>
            <button id="closeModal" type="button" class="text-gray-400 hover:text-gray-200 transition-colors" aria-label="Close modal">
            <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <div class="mb-6">
            <p class="text-gray-400 mb-4">Click the button below to open your default email client and send us your requirements:</p>
            <div class="rounded-lg p-4 mb-4" style="background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.2);">
            <p class="text-orange-300 font-medium text-center">info@cloudcarehost.com</p>
            </div>
            <p class="text-sm text-gray-500 mb-4">If your email client doesn't open automatically, you can copy the email address above and send us a message manually.</p>
        </div>
        <div class="flex space-x-3">
            <button id="openEmailBtn" class="flex-1 btn-accent text-white font-semibold py-3 px-4 rounded-lg transition-colors flex items-center justify-center">
            <i class="fas fa-envelope mr-2"></i> Open Email
            </button>
            <button id="copyEmailBtn" class="flex-1 font-semibold py-3 px-4 rounded-lg transition-colors flex items-center justify-center" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4); color: #d1d5db;">
            <i class="fas fa-copy mr-2"></i> Copy
            </button>
        </div>
        </div>
    </div>
    </div>

    <style>
    /* Modal hidden by default */
    .modal-overlay {
        display: none;              
        position: fixed;
        inset: 0;
        align-items: center;
        justify-content: center;
        z-index: 50;
        background-color: rgba(0,0,0,0.55); 
        transition: opacity 0.25s ease;
    }

    /* Visible state */
    .modal-overlay.show {
        display: flex;
        opacity: 1;
    }

    /* Modal content animation */
    .modal-content {
        transform: scale(0.95);
        transition: transform 0.25s ease, opacity 0.25s ease;
        opacity: 0;
    }
    .modal-overlay.show .modal-content {
        transform: scale(1);
        opacity: 1;
    }

    /* Optional: keep your custom shadows & rounded corners */
    .modal-content { box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); }
    </style>

     <!-- Blog Section -->
        <section class="bg-black bg-[#101010] py-20">
            <div class="container max-w-screen-xl mx-auto px-4">
                <!-- Heading + Button -->
                <div class="flex justify-between items-center mb-10">
                    <h2 class="text-2xl md:text-3xl font-bold text-white">Articles : Insights to help you choose the right technology</h2>
                    <a href="{{ url('/articles') }}"
                        class="btn-accent text-white px-6 py-2 rounded-lg transition">
                        View all posts
                    </a>
                </div>
        
                <!-- Cards Grid -->
                @if($blogs->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                        @foreach($blogs as $blog)
                            <div class="dark-card rounded-xl overflow-hidden transition">
                                <img src="{{ asset($blog->thumbnail) }}" alt="{{ $blog->title }}" class="w-full h-40 object-cover">
                                <div class="p-5">
                                    <p class="text-sm text-gray-500 font-semibold">CloudCareHost</p>

                                    <h3 class="text-lg font-semibold mb-2 text-white">
                                        @php
                                            $path = $blog->type === 'blog'
                                                ? 'single-articles/' . $blog->slug
                                                : ($blog->type === 'kb'
                                                    ? 'knowledge-base/' . $blog->slug
                                                    : '#');
                                        @endphp
                                        <a href="{{ url($path) }}" class="hover:text-orange-400">
                                            {{ Str::limit($blog->title, 70) }}
                                        </a>
                                    </h3>

                                    <span class="text-gray-500 text-sm">
                                        {{-- Example: You can fetch category name if you join categories --}}
                                        {{ $blog->type ?? 'General' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach

                    </div>
                @endif
            </div>
        </section>
    <!-- Final CTA Section -->
    <section id="contact" class="bg-black bg-[#101010] relative flex items-center justify-center py-20" style="background: #111827;">
        
        <div class="absolute inset-0" style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.15) 0%, transparent 70%);"></div>

        <div class="relative z-10 text-center px-6 max-w-4xl">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-snug">
                Let's Build Something Great Together
            </h1>
            <p class="text-xl md:text-2xl text-gray-400 leading-relaxed mb-8">
                Ready to transform your business with custom digital solutions? Get in touch with our team for a free consultation and quote.
            </p>

            <a href="{{ route('contact') }}"
               class="btn-accent inline-block text-white px-8 py-4 rounded-lg font-semibold shadow-lg transition-colors">
                Start Your Project Today
            </a>
        </div>
    </section>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .scroll-mt-20 {
            scroll-margin-top: 5rem;
        }

        a, .transition-all {
            transition: all 0.3s ease;
        }

        .hover\:shadow-xl:hover {
            transform: translateY(-5px);
        }
        .service-item {
            transition: all 0.3s ease;
        }
        .dropdown-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        .dropdown-content.open {
            max-height: 200px;
        }
        .service-title {
            cursor: pointer;
            transition: color 0.2s;
        }
        .service-title:hover {
            color: #818cf8;
        }
        @keyframes scroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }
        
        /* Custom button colors */
        .btn-website {
            background-color: #4f46e5;
        }
        
        .btn-website:hover {
            background-color: #4338ca;
        }
        
    </style>
    <script>
    document.addEventListener('DOMContentLoaded', function() {

        /* ========== DROPDOWN TOGGLE (Services Section) ========== */
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        const serviceTitles = document.querySelectorAll('.service-title');

        function toggleDropdown(item) {
            const content = item.querySelector('.dropdown-content');
            if (content) content.classList.toggle('open');
        }

        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', e => {
                e.stopPropagation();
                toggleDropdown(toggle.closest('.service-item'));
            });
        });

        serviceTitles.forEach(title => {
            title.addEventListener('click', e => {
                e.stopPropagation();
                toggleDropdown(title.closest('.service-item'));
            });
        });


        /* ========== QUOTE MODAL (Simplified) ========== */
        const emailAddress = "info@cloudcarehost.com";
        const quoteModal = document.getElementById('quoteModal');
        const modalTitle = document.getElementById('modalTitle');
        const closeModal = document.getElementById('closeModal');
        const openEmailBtn = document.getElementById('openEmailBtn');
        const copyEmailBtn = document.getElementById('copyEmailBtn');
        const quoteButtons = document.querySelectorAll('.quote-btn');

        const modalTitles = {
            'website': 'Website Quote Request',
            'mobile-app': 'Mobile App Quote Request',
            'enterprise': 'Enterprise Software Quote Request',
            'custom': 'Custom Project Quote'
        };

        // Generic, short email template for all
        const genericTemplate = {
            subject: 'Project Quote Request',
            body: `Hi CloudCareHost,

            I'd like to get a quote for my project.

            Project Type: [Website / Mobile App / Enterprise / Custom]
            Brief Description: [Add a short summary here]
            Contact Info: [Your email / phone]

            Thanks,
            [Your Name]`
                };

        function showModal() {
            quoteModal.classList.add('show');
            document.documentElement.style.overflow = 'hidden';
        }

        function hideModal() {
            quoteModal.classList.remove('show');
            document.documentElement.style.overflow = '';
        }

        // Open modal for all quote buttons
        quoteButtons.forEach(button => {
            button.addEventListener('click', e => {
                e.preventDefault();
                const type = button.dataset.type || 'custom';
                modalTitle.textContent = modalTitles[type] || 'Project Quote';
                openEmailBtn.onclick = function() {
                    const subject = encodeURIComponent(genericTemplate.subject);
                    const body = encodeURIComponent(genericTemplate.body);
                    window.location.href = `mailto:${emailAddress}?subject=${subject}&body=${body}`;
                    setTimeout(hideModal, 400);
                };
                showModal();
            });
        });

        // Close button
        closeModal.addEventListener('click', e => {
            e.preventDefault();
            hideModal();
        });

        // Close on outside click
        quoteModal.addEventListener('click', e => {
            if (e.target === quoteModal) hideModal();
        });

        // ESC key close
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && quoteModal.classList.contains('show')) hideModal();
        });

        // Copy email button
        copyEmailBtn.addEventListener('click', () => {
            navigator.clipboard.writeText(emailAddress).then(() => {
                const original = copyEmailBtn.innerHTML;
                copyEmailBtn.innerHTML = '<i class="fas fa-check mr-2"></i> Copied!';
                copyEmailBtn.style.background = 'rgba(34, 197, 94, 0.3)';
                copyEmailBtn.style.borderColor = 'rgba(34, 197, 94, 0.5)';
                copyEmailBtn.style.color = '#4ade80';
                setTimeout(() => {
                    copyEmailBtn.innerHTML = original;
                    copyEmailBtn.style.background = 'rgba(30, 41, 59, 0.6)';
                    copyEmailBtn.style.borderColor = 'rgba(55, 65, 81, 0.4)';
                    copyEmailBtn.style.color = '#d1d5db';
                }, 1500);
            });
        });

        // Prevent modal inner clicks from closing
        const modalContent = quoteModal.querySelector('.modal-content');
        modalContent.addEventListener('click', e => e.stopPropagation());
    });
    </script>

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Service",
  "name": "Software Development & IT Services",
  "url": "{{ url()->current() }}",
  "provider": {
    "@@type": "Organization",
    "name": "CloudCareHost"
  },
  "areaServed": "Worldwide",
  "description": "All-in-one software development including websites, mobile apps, enterprise software, SaaS products and support.",
  "hasOfferCatalog": {
    "@@type": "OfferCatalog",
    "name": "Development Services",
    "itemListElement": [
      { "@@type": "Service", "name": "Web Development" },
      { "@@type": "Service", "name": "Mobile App Development" },
      { "@@type": "Service", "name": "Enterprise Software Development" },
      { "@@type": "Service", "name": "SaaS Application Development" },
      { "@@type": "Service", "name": "ERP & CRM Solutions" },
      { "@@type": "Service", "name": "Custom Software Development" },
      { "@@type": "Service", "name": "UI/UX Design" },
      { "@@type": "Service", "name": "API Development & Integration" },
      { "@@type": "Service", "name": "Maintenance & Support" }
    ]
  }
}
</script>
@endpush
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "AggregateOffer",
  "url": "{{ url()->current() }}",
  "priceCurrency": "USD",
  "offers": [
    {
      "@@type": "Offer",
      "name": "Website Development",
      "price": "60",
      "priceCurrency": "USD"
    },
    {
      "@@type": "Offer",
      "name": "Mobile App Development",
      "lowPrice": "1800",
      "highPrice": "40000",
      "priceCurrency": "USD"
    },
    {
      "@@type": "Offer",
      "name": "Enterprise Software Development",
      "price": "40000",
      "priceCurrency": "USD"
    }
  ]
}
</script>
@endpush
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ItemList",
  "name": "Case Studies",
  "itemListElement": [
    {
      "@@type": "CreativeWork",
      "name": "E-Commerce Revamp",
      "description": "Migrated legacy store to modern stack and increased conversions."
    },
    {
      "@@type": "CreativeWork",
      "name": "Mobile Field App",
      "description": "Android app for field technicians reducing report time."
    },
    {
      "@@type": "CreativeWork",
      "name": "ERP Implementation",
      "description": "Centralized inventory and reporting across stores."
    }
  ]
}
</script>
@endpush

</x-user-layout>
