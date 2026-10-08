<!-- 14. Free Website Migration & Custom Config (Banner Layouts like Screenshot 3) -->
<section class="bg-white py-8 lg:py-12 !pt-1 relative z-10">
<div class="container max-w-screen-xl mx-auto px-4 space-y-16">
<!-- Migration Banner -->
<div class="bg-white border border-gray-200 rounded-[2rem] p-8 md:p-16 flex flex-col md:flex-row items-center gap-10 shadow-2xl relative overflow-hidden">
<div class="md:w-1/2 relative z-10">
<h3 class="text-4xl font-bold mb-4 text-gray-900 font-poppins">Free Website Migration</h3>
<p class="text-gray-700 text-sm mb-8 leading-relaxed max-w-md">Moving to a new hosting provider shouldn't be complicated. Our migration specialists handle the transfer process carefully to minimize downtime and reduce unnecessary interruptions. Whether you're moving a website, application, database, or an entire server environment, our team will help ensure a smooth transition from start to finish.</p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-2 text-sm text-primary font-medium mb-8">
<div><i class="far fa-check-circle mr-2"></i> Website migration assistance</div>
<div><i class="far fa-check-circle mr-2"></i> Email transfer support</div>
<div><i class="far fa-check-circle mr-2"></i> DNS configuration assistance</div>
<div><i class="far fa-check-circle mr-2"></i> Post-migration testing</div><div><i class="far fa-check-circle mr-2"></i> Database migration</div><div><i class="far fa-check-circle mr-2"></i> Server configuration review</div>
</div>
<a href="{{ route('contact') }}" class="inline-block border-2 border-primary hover:bg-primary hover:text-white text-primary font-bold py-2.5 px-8 rounded-lg transition-colors text-sm"> Get Started </a>
</div>
<!-- Right Image / Graphics -->
<div class="md:w-1/2 flex justify-end relative z-10">
<div class="relative w-full max-w-lg">
<img src="{{ asset('images/wordpress-migration-enhanced-v2.webp') }}" srcset="{{ asset('images/wordpress-migration-enhanced-v2.webp') }} 768w, {{ asset('images/wordpress-migration-enhanced-v2@2x.webp') }} 1536w" sizes="(min-width: 1024px) 512px, (min-width: 768px) 45vw, 92vw" alt="Hosting specialist helping with a website migration" width="1536" height="1024" class="w-full h-auto drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)]" loading="lazy" decoding="async">
<!-- Floating Badge -->
<div class="absolute left-2 bottom-4 bg-white border border-gray-200 border-primary/20 p-3 rounded-xl shadow-lg flex items-center gap-3">
<div class="w-12 h-12 bg-primary/10 border-2 border-primary rounded-full flex items-center justify-center text-primary text-xl"><i class="fas fa-check"></i></div>
<div>
<div class="text-gray-900 text-sm font-bold">Migration</div>
<div class="text-gray-600 text-xs">Completed</div>
</div>
</div>
</div>
</div>
</div>
@if ($showCustomConfig ?? false)
<!-- Custom Configuration Separate Box -->
<div class="bg-white border border-gray-200 rounded-[2rem] p-8 md:p-16 text-center max-w-5xl mx-auto shadow-2xl relative overflow-hidden">
<div class="absolute inset-0 /5 to-transparent"></div>
<div class="relative z-10">
<i class="fas fa-tools text-4xl text-primary mb-6 bg-primary/10 w-20 h-20 rounded-full inline-flex items-center justify-center"></i>
<h3 class="text-3xl font-bold mb-4 text-gray-900 font-poppins">Need a Custom VPS Configuration?</h3>
<p class="text-gray-600 text-base mb-10 leading-relaxed max-w-2xl mx-auto">Some projects require more flexibility than standard hosting plans can provide. Our specialists can build a custom environment tailored to your exact requirements.</p>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-700 text-left">
<div class="border border-gray-200 p-4 rounded-xl hover:border-primary/30 transition-colors"><i class="fas fa-microchip text-primary mb-2 block text-xl"></i> Tailored CPU, RAM, & NVMe storage</div>
<div class="border border-gray-200 p-4 rounded-xl hover:border-primary/30 transition-colors"><i class="fas fa-shield-alt text-primary mb-2 block text-xl"></i> Backup & security configurations</div>
<div class="border border-gray-200 p-4 rounded-xl hover:border-primary/30 transition-colors"><i class="fab fa-linux text-primary mb-2 block text-xl"></i> Flexible operating system options</div>
<div class="border border-gray-200 p-4 rounded-xl hover:border-primary/30 transition-colors"><i class="fas fa-map-marker-alt text-primary mb-2 block text-xl"></i> Data center location options</div>
<div class="border border-gray-200 p-4 rounded-xl hover:border-primary/30 transition-colors"><i class="fas fa-sliders-h text-primary mb-2 block text-xl"></i> Preferred control panel selection</div>
<div class="border border-gray-200 p-4 rounded-xl hover:border-primary/30 transition-colors"><i class="fas fa-tachometer-alt text-primary mb-2 block text-xl"></i> Workload-specific optimization</div>
<div class="border border-gray-200 p-4 rounded-xl hover:border-primary/30 transition-colors"><i class="fas fa-network-wired text-primary mb-2 block text-xl"></i> Dedicated IP addresses</div>
<div class="border border-gray-200 p-4 rounded-xl hover:border-primary/30 transition-colors"><i class="fas fa-arrow-up text-primary mb-2 block text-xl"></i> Resource upgrades whenever required</div>
</div>
<div class="mt-8">
<a href="mailto:support@cloudcarehost.com" class="text-primary font-bold hover:text-primary transition-colors bg-primary/10 px-6 py-3 rounded-full border border-gray-200 border-primary/20">Contact us for custom setup <i class="fas fa-arrow-right ml-1"></i></a>
</div>
</div>
</div>
@endif
</div>
</section>
