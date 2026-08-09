<x-user-layout>
    @section('title', 'Buy SSL Certificate | Secure Your Website with HTTPS - CloudCareHost')
    @section('meta_description', 'Protect your website with SSL certificates. Enable HTTPS, boost SEO rankings, and earn visitor trust with 256-bit encryption and a secure padlock.')
    @section('meta_keywords', 'buy ssl certificate, website ssl security, ssl for website, https ssl certificate, affordable ssl certificates, wildcard ssl, trusted ssl provider')
    @section('meta_author', 'Cloud Care Host')
    <!-- Hero Section with anchor link -->
    <section class="bg-black bg-[#101010] relative h-screen flex items-center"
        style="background-image: url('{{ asset('images/ssl.webp') }}')">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-60"></div>
        <!-- Glow -->
        <div class="absolute inset-0" style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.10) 0%, transparent 70%);"></div>

        <!-- Left Content -->
        <div class="relative z-10 px-6 md:px-16 max-w-2xl text-left animate__animated animate__fadeInLeft">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-snug">
                Website Security Made Easy with
                <span class="bg-gradient-to-r from-orange-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                    CloudCareHost SSL
                </span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 mb-8">
                In today's digital world, website security is essential. An SSL certificate not only protects
                your site and your visitors' data but also boosts trust and improves search engine rankings.
                At CloudCareHost, we provide easy-to-install, reliable SSL certificates to keep your website
                secure and your business credible.
            </p>

            <!-- CTA Button - Links to plans section -->
            <a href="#plans-section"
                class="btn-accent inline-block px-6 py-4 font-medium rounded-lg transition-colors">
                Get Your SSL Now
            </a>
        </div>
    </section>

    <!-- Plans Section with ID for anchor navigation -->
    <section id="plans-section" class="bg-black bg-[#101010] py-20 scroll-mt-20">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center mb-4 text-white">Buy SSL Certificates</h2>
            <p class="text-gray-400 text-lg text-center max-w-2xl mx-auto mb-8">Choose a plan that fits your budget,
                Our platform is truly unique. We've got you covered with both managed and self-managed hosting.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Starter Plan Card -->
                @foreach($data as $plan)
                <div class="plan-card" data-plan="starter">
                    <div class="plan-card-dark overflow-hidden transition-all">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-xl font-bold text-white">{{ $plan->name }}</h3>
                                <span
                                    class="bg-orange-500/20 text-orange-300 text-xs font-semibold px-2.5 py-0.5 rounded">Popular</span>
                            </div>

                            <div class="mb-6">
                                <div class="text-3xl font-bold mb-1 text-white">
                                    <span class="plan-price">${{$plan->usd_annually}}</span>
                                    <span class="text-sm font-normal text-gray-500">/billed yearly</span>
                                </div>
                            </div>
                            <ul class="space-y-2 mb-6">
                                @php
                                    $features = json_decode($plan->features_json);
                                @endphp
                                @foreach($features as $feature)
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-orange-400 mt-1 mr-2 text-sm"></i>
                                        <span class="text-gray-400">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <a href="{{$plan->product_url}}"
                                class="btn-accent block w-full text-center py-2 px-4 rounded-lg font-medium transition-colors">
                                Get Started
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section with anchor link -->
    <section class="bg-black bg-[#101010] relative flex items-center justify-center py-16" style="background: #0b0f19;">
        <!-- Glow overlay -->
        <div class="absolute inset-0" style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.12) 0%, transparent 70%);"></div>

        <!-- Centered Content -->
        <div class="relative z-10 text-center px-6 max-w-4xl animate__animated animate__fadeInDown">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-snug">
                Get Your Website Secured Today
            </h1>
            <p class="text-xl md:text-2xl text-gray-400 leading-relaxed mb-8">
                Don't compromise on security. Protect your visitors, enhance trust, and boost your SEO rankings with
                CloudCareHost SSL certificates. Installing and managing SSL is fast, reliable, and hassle-free,
                so your website stays safe and trusted 24/7.
            </p>

            <!-- CTA Button - Links to plans section -->
            <a href="#plans-section"
               class="inline-block px-8 py-4 rounded-lg font-semibold transition-colors"
               style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(99, 102, 241, 0.4); color: #c7d2fe;"
               onmouseover="this.style.background='rgba(99, 102, 241, 0.15)'"
               onmouseout="this.style.background='rgba(30, 41, 59, 0.6)'">
                Secure Your Website Now
            </a>
        </div>
    </section>

    <!-- Why SSL Section -->
    <section id="plans" class="bg-black bg-[#101010] py-20">
        <div class="container mx-auto px-6 lg:px-16 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- Left Content -->
            <div class="space-y-6 animate__animated animate__fadeInLeft">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                    Why SSL Certificates Matter
                </h2>
                <ul class="space-y-4 text-gray-400 text-lg leading-relaxed list-disc pl-6">
                    <li><strong class="text-gray-200">Encrypt Sensitive Data:</strong> SSL secures all transmitted data, including logins, personal info, and payments.</li>
                    <li><strong class="text-gray-200">Build Trust and Credibility:</strong> HTTPS and the padlock icon increase visitor trust, crucial for eCommerce and business sites.</li>
                    <li><strong class="text-gray-200">Improve Search Engine Rankings:</strong> Google favors HTTPS, boosting your SEO visibility.</li>
                    <li><strong class="text-gray-200">Protect Against Cyber Threats:</strong> SSL reduces risks from phishing, breaches, and man-in-the-middle attacks.</li>
                    <li><strong class="text-gray-200">Meet Compliance Requirements:</strong> Required in industries like finance, healthcare, and eCommerce for PCI DSS and regulations.</li>
                </ul>
            </div>

            <!-- Right Image -->
            <div class="flex justify-center animate__animated animate__fadeInRight">
                <img src="{{ asset('images/ssl-security.webp') }}"
                     alt="SSL Certificate Security"
                     class="max-w-full lg:max-w-md rounded-lg shadow-lg shadow-black/30">
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="bg-black bg-[#101010] p-20 py-20">
        <div class="rounded-xl p-8 py-12" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1rem;">
            <h2 class="text-3xl font-bold font-montserrat mb-8 text-center text-white">Frequently Asked Questions</h2>

            <div class="space-y-4">
                <!-- Q2 -->
                <details class="border-b border-gray-700/50 pb-4">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>Why Do I Need an SSL Certificate?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                    </summary>
                    <div class="mt-2 text-gray-400">
                        <p>
                            An SSL certificate secures the connection between a user's browser and your website. SSL certification ensures that the data exchanged remains private and integral.
                             It also helps build trust with visitors by displaying a padlock icon and "https://" in the browser's address bar.
                        </p>
                    </div>
                </details>

                <!-- Q3 -->
                <details class="border-b border-gray-700/50 pb-4">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>What types of SSL certificates are available with Ultahost?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                    </summary>
                    <div class="mt-2 text-gray-400">
                        <p>
                            There are different types of SSL certificates Ultahost offers varying levels of validation. Domain Validation (DV) certificates are the most basic.
                            Then there are Organization Validation (OV) certificates. And lastly Extended Validation (EV) certificates. EV certificates provide the highest level
                            of trust with green address bars.
                        </p>
                    </div>
                </details>

                <!-- Q4 -->
                <details class="border-b border-gray-700/50 pb-4">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>Which Ultahost SSL certificate do I need?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                    </summary>
                    <div class="mt-2 text-gray-400">
                        <p>
                           The best SSL certificate for your website depends on your specific needs and the level of trust you want to convey to visitors.
                           If you collect sensitive data, an OV or EV certificate is recommended. For basic security on a non-commercial website, a DV certificate would be ideal.
                        </p>
                    </div>
                </details>

                <!-- Q5 -->
                <details class="border-b border-gray-700/50 pb-4">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>How Long Does an SSL Certificate Last?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                    </summary>
                    <div class="mt-2 text-gray-400">
                        <p>
                         The validity period of an SSL certificate varies depending on the type and issuer.
                         Typically, SSL certificates are issued for one to two years. After expiration, you'll need to renew your certificate to maintain secure connections.
                        </p>
                    </div>
                </details>

                <!-- Q8 -->
                <details class="border-b border-gray-700/50 pb-4">
                    <summary class="flex justify-between items-center w-full text-left font-medium cursor-pointer list-none text-gray-200">
                        <span>Do SSL Certificates Affect Website Speed?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                    </summary>
                    <div class="mt-2 text-gray-400">
                        <p>
                            SSL certificates don't slow down websites much. It adds only a tiny bit of extra work to transfer data. Plus, having an SSL
                             certificate can actually make your website faster. Google likes websites with SSL certificates and might rank them higher in search results,
                             which could boost your site's performance.
                        </p>
                    </div>
                </details>
            </div>
        </div>
    </section>

    <style>
        details > summary {
            list-style: none;
        }

        details > summary::-webkit-details-marker {
            display: none;
        }

        details[open] > summary i {
            transform: rotate(180deg);
        }

        html {
            scroll-behavior: smooth;
        }

        .scroll-mt-20 {
            scroll-margin-top: 5rem;
        }

        a {
            transition: all 0.3s ease;
        }

        .plan-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }
    </style>
    @push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Product",
  "name": "SSL Certificates",
  "description": "Buy SSL certificates to secure your website with HTTPS encryption, boost SEO rankings, and build user trust.",
  "image": "{{ asset('images/ssl.webp') }}",
  "brand": {
    "@@type": "Brand",
    "name": "CloudCareHost"
  },
  "sku": "CCH-SSL",
  "category": "Security > SSL Certificates",
  "offers": {
    "@@type": "AggregateOffer",
    "priceCurrency": "USD",
    "lowPrice": "{{ $data->min('usd_annually') }}",
    "highPrice": "{{ $data->max('usd_annually') }}",
    "offerCount": "{{ count($data) }}",
    "availability": "https://schema.org/InStock",
    "url": "{{ url()->current() }}"
  }
}
</script>
@endpush
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    {
      "@@type": "Question",
      "name": "Why Do I Need an SSL Certificate?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "An SSL certificate secures the connection between a user's browser and your website, ensuring that the data exchanged remains private and integral. It also helps build trust with visitors by displaying a padlock icon and https in the browser's address bar."
      }
    },
    {
      "@@type": "Question",
      "name": "What types of SSL certificates are available with CloudCareHost?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "CloudCareHost provides different types of SSL certificates including Domain Validation SSL, Organization Validation SSL, and Extended Validation SSL that delivers the highest trust level."
      }
    },
    {
      "@@type": "Question",
      "name": "Which SSL certificate do I need?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "The best SSL certificate depends on your website needs. For basic security, use a DV SSL certificate. For eCommerce or websites handling sensitive data, an OV or EV SSL certificate is recommended."
      }
    },
    {
      "@@type": "Question",
      "name": "How Long Does an SSL Certificate Last?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "SSL certificates are typically valid for one to two years depending on the type and issuer. After expiration, it must be renewed to maintain secure encrypted connections."
      }
    },
    {
      "@@type": "Question",
      "name": "Do SSL Certificates Affect Website Speed?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "SSL certificates do not significantly slow down websites. Modern servers handle encryption efficiently, and HTTPS may even improve SEO and overall website performance."
      }
    }
  ]
}
</script>
@endpush

</x-user-layout>
