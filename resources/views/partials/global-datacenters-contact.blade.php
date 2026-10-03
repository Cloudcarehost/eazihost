<!-- 15. Global Data Centers & Contact -->
<section class="bg-white pt-2 pb-8 lg:pt-6 lg:pb-12 relative z-10">
<div class="container max-w-screen-xl mx-auto px-4">
@if ($showDatacenters ?? true)
<div class="/40 border border-gray-200 border-primary/20 rounded-3xl p-8 md:p-12 mb-12 flex flex-col md:flex-row items-center gap-8 shadow-2xl">
<div class="md:w-1/2 lg:w-3/5">
<h2 class="text-3xl font-bold mb-4 font-poppins text-gray-900">Global Data Centers for Better Performance</h2>
<p class="text-gray-600 text-sm mb-6 leading-relaxed max-w-2xl">Deploy your websites and applications closer to your audience with strategically located data centers in <span class="text-primary font-bold">New York (USA)</span>, <span class="text-primary font-bold">London (UK)</span>, <span class="text-primary font-bold">Singapore</span>, and <span class="text-primary font-bold">Mumbai (India)</span>. Built to deliver reliable connectivity and low latency.</p>
<div class="flex flex-wrap gap-4">
<span class="bg-blue-50 text-primary px-3 py-1 rounded text-xs font-bold border border-gray-200 border-primary/30">Built-In DDoS Protection</span>
<span class="bg-blue-50 text-primary px-3 py-1 rounded text-xs font-bold border border-gray-200 border-primary/30">Low-Latency Network</span>
<span class="bg-blue-50 text-primary px-3 py-1 rounded text-xs font-bold border border-gray-200 border-primary/30">Enterprise Infrastructure</span>
</div>
</div>
<div class="md:w-1/2 lg:w-2/5 flex justify-center">
<img src="{{ asset('images/cloudcarehost-global-data-centers.webp') }}" srcset="{{ asset('images/cloudcarehost-global-data-centers.webp') }} 707w, {{ asset('images/cloudcarehost-global-data-centers@2x.webp') }} 1414w" sizes="(min-width: 1024px) 460px, 92vw" alt="CloudCareHost data centers in New York, London, Mumbai, and Singapore" title="CloudCareHost Global Data Centers" loading="lazy" decoding="async" width="707" height="353" class="w-full max-w-[707px] h-auto">
</div>
</div>
@endif
<div class="text-center max-w-2xl mx-auto">
<h2 class="text-3xl font-bold mb-4 font-poppins text-gray-900">Contact Our Team</h2>
<p class="text-gray-600 text-sm mb-8">Every project has unique requirements, and our team is here to help you choose the right solution. Whether you need hosting advice, migration assistance, or a custom setup, we'll guide you every step of the way.</p>
<div class="flex flex-wrap justify-center gap-6 mb-8">
<a href="mailto:support@cloudcarehost.com" class="flex items-center gap-2 text-gray-900 bg-white hover:bg-gray-50 hover:border-gray-300 px-6 py-3 rounded-full transition-colors border border-gray-200"><i class="fas fa-envelope text-primary"></i> support@cloudcarehost.com</a>
<button onclick="window.Tawk_API ? Tawk_API.toggle() : false" class="flex items-center gap-2 text-white bg-primary-hover hover:bg-primary px-6 py-3 rounded-full transition-colors font-bold shadow-lg shadow-primary-hover/30" style="color: #ffffff !important;"><i class="fas fa-comments"></i> 24/7 Live Chat</button>
</div>
</div>
</div>
</section>
