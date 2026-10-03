<!-- 15. Global Data Centers & Contact -->
<section class="bg-white pt-2 pb-8 lg:pt-6 lg:pb-12 relative z-10">
<div class="container max-w-screen-xl mx-auto px-4">
@if ($showDatacenters ?? true)
<div class="/40 border border-gray-200 border-primary/20 rounded-3xl p-8 md:p-12 mb-20 flex flex-col md:flex-row items-center gap-8 shadow-2xl">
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
<style>
.cch-contact { display: grid; grid-template-columns: 1.1fr 1fr; align-items: center; gap: 2.5rem; padding: 2rem; border: 1px solid #e2e8f0; border-radius: 30px; background: #fff; box-shadow: 0 14px 45px rgba(15,23,42,.06); }
.cch-contact-copy { padding: .5rem 1rem; }
.cch-contact-eyebrow { display: inline-flex; align-items: center; gap: .5rem; color: var(--color-primary); font-size: .6875rem; letter-spacing: .12em; text-transform: uppercase; font-weight: 700; margin-bottom: 1rem; }
.cch-contact-eyebrow::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.cch-contact h2 { font-size: clamp(2rem,3.5vw,3rem); line-height: 1.15; letter-spacing: -.035em; color: #0f172a; font-weight: 700; margin: 0 0 1rem; }
.cch-contact-description { color: #64748b; font-size: .9375rem; line-height: 1.75; max-width: 470px; margin: 0 0 1.5rem; }
.cch-contact-services { display: flex; flex-wrap: wrap; gap: .5rem 1.25rem; margin-bottom: 1.5rem; color: #475569; font-size: .8125rem; }
.cch-contact-services span { display: inline-flex; align-items: center; gap: .375rem; }
.cch-contact-services svg { color: var(--color-primary); }
.cch-contact-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; }
.cch-contact-chat { display: inline-flex; align-items: center; gap: .625rem; padding: .875rem 1.25rem; border-radius: 12px; background: var(--color-primary); color: #fff !important; border: 1px solid var(--color-primary); font-weight: 700; font-size: .875rem; box-shadow: 0 6px 18px rgba(14,165,233,.18); transition: background .2s, transform .2s; cursor: pointer; }
.cch-contact-chat:hover { background: var(--color-primary-hover, #0284c7); transform: translateY(-2px); }
.cch-contact-email { display: inline-flex; align-items: center; gap: .5rem; color: #334155; font-size: .8125rem; text-decoration: none; overflow-wrap: anywhere; }
.cch-contact-email:hover { color: var(--color-primary); }
.cch-contact-chat:focus-visible, .cch-contact-email:focus-visible { outline: 3px solid var(--color-primary); outline-offset: 4px; }
.cch-contact-visual { position: relative; min-width: 0; }
.cch-contact-photo { display: block; width: 100%; aspect-ratio: 3 / 2; object-fit: cover; border-radius: 22px; }
.cch-contact-caption { position: absolute; bottom: 1rem; left: 1rem; right: 1rem; display: flex; align-items: center; gap: .75rem; padding: .875rem 1rem; border-radius: 14px; background: rgba(255,255,255,.95); border: 1px solid #fff; box-shadow: 0 6px 24px rgba(15,23,42,.1); }
.cch-contact-caption-icon { display: grid; place-items: center; flex: 0 0 38px; height: 38px; border-radius: 12px; background: #eff6ff; color: var(--color-primary); }
.cch-contact-caption strong { display: block; color: #0f172a; font-size: .875rem; line-height: 1.4; }
.cch-contact-caption small { display: block; color: #64748b; font-size: .75rem; margin-top: .125rem; }
@media (max-width: 1023px) { .cch-contact { gap: 1.5rem; padding: 1.5rem; } .cch-contact-copy { padding: 0; } }
@media (max-width: 767px) { .cch-contact { grid-template-columns: 1fr; padding: 1.25rem; border-radius: 24px; } .cch-contact-description { max-width: none; } .cch-contact-photo { border-radius: 18px; } .cch-contact-caption { bottom: .75rem; left: .75rem; right: .75rem; padding: .75rem; } }
@media (prefers-reduced-motion: reduce) { .cch-contact-chat { transition: none; } .cch-contact-chat:hover { transform: none; } }
</style>
<div class="cch-contact" aria-labelledby="cch-contact-title">
    <div class="cch-contact-copy">
        <span class="cch-contact-eyebrow">People behind your hosting</span>
        <h2 id="cch-contact-title" class="font-poppins">Contact Our Team</h2>
        <p class="cch-contact-description">Your next step starts with a conversation. From choosing a hosting plan to moving your website or planning a custom setup, we’re here to help.</p>
        <div class="cch-contact-services">
            <span><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Hosting advice</span>
            <span><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Migration help</span>
            <span><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Custom solutions</span>
        </div>
        <div class="cch-contact-actions">
            <button type="button" class="cch-contact-chat" onclick="if (window.Tawk_API &amp;&amp; typeof window.Tawk_API.toggle === 'function') { window.Tawk_API.toggle(); } else { window.location.href = this.dataset.contactUrl; }" data-contact-url="{{ route('contact') }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5H4l-3 2 2-6a8.5 8.5 0 1 1 18-4.5Z"/><path d="M8 11h8m-8 4h5"/></svg>
                24/7 Live Chat
            </button>
            <a class="cch-contact-email" href="mailto:sales@cloudcarehost.com">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg>
                sales@cloudcarehost.com
            </a>
        </div>
    </div>
    <div class="cch-contact-visual">
        <img class="cch-contact-photo" src="{{ asset('images/cloudcarehost-support-team.webp') }}" alt="Illustrative photo of technical support professionals working together in a bright office" width="960" height="640" loading="lazy" decoding="async">
        <div class="cch-contact-caption">
            <span class="cch-contact-caption-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 14v-3a8 8 0 0 1 16 0v3M20 17v1a3 3 0 0 1-3 3h-3"/><rect x="2" y="11" width="4" height="7" rx="2"/><rect x="18" y="11" width="4" height="7" rx="2"/></svg></span>
            <div><strong>Real conversations. Helpful guidance.</strong><small>Hosting support, whenever you need it.</small></div>
        </div>
    </div>
</div>
</div>
</section>
