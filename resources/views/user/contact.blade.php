<x-user-layout>
<!-- cch-page-presentation:v2 -->
@section('title', 'Contact EaziHost | 24/7 Hosting Support & Sales')
@section('meta_description', 'Get in touch with EaziHost support, sales, billing, or migration engineers. Reach us via contact form, email, or phone.')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-8 pb-10 md:pt-12 lg:pt-[72px] md:pb-12 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] text-center">
      <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5">
        <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
        24/7 Support &amp; Inquiries
      </span>
      <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[48px] xl:text-[56px] leading-[1.18] tracking-[-0.015em] mb-4">
        Contact <span class="ho-ai-gradient-strong font-bold">EaziHost</span>
      </h1>
      <p class="text-base sm:text-lg text-[#555555] max-w-2xl mx-auto mb-7">
        Questions about hosting plans, migrations, domains, or technical troubleshooting? Reach our team anytime—we reply promptly.
      </p>
      <div class="flex flex-wrap justify-center gap-3">
        <button type="button" id="mailUsBtn" class="ho-btn-lime">
          <i class="fas fa-envelope mr-2"></i> Mail Us Directly
        </button>
        <a href="{{ route('knowledge-base') }}" class="ho-btn-ghost">Browse Knowledge Base</a>
      </div>
    </div>

    {{-- Mail Us Modal --}}
    <div id="mailUsModal" class="fixed inset-0 flex items-center justify-center z-50 hidden bg-black/60 backdrop-blur-sm">
      <div class="max-w-md w-full mx-4 bg-white rounded-3xl border border-[rgba(32,32,32,0.08)] shadow-2xl p-6 sm:p-8">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xl font-bold text-[#262626]">Email Us</h3>
          <button type="button" id="closeModal" class="text-[#555555] hover:text-[#262626]"><i class="fas fa-times text-lg"></i></button>
        </div>
        <p class="text-sm text-[#555555] mb-4">Click below to open your email client or copy our direct inbox:</p>
        <div class="bg-[#f9fcf5] rounded-2xl p-4 mb-4 border border-[#accc54]">
          <p class="text-[#262626] font-bold text-center">info@eazihost.com</p>
        </div>
        <div class="flex gap-3">
          <button type="button" id="openEmailBtn" class="ho-btn-lime flex-1 justify-center"><i class="fas fa-envelope mr-2"></i> Open Email</button>
          <button type="button" id="copyEmailBtn" class="ho-btn-ghost flex-1 justify-center"><i class="fas fa-copy mr-2"></i> Copy</button>
        </div>
      </div>
    </div>
  </section>

  {{-- 2. CONTACT FORM & GET IN TOUCH CARDS --}}
  <section class="py-12 lg:py-20 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

        {{-- Contact Form --}}
        <div class="lg:col-span-7 bg-white border border-[rgba(32,32,32,0.08)] rounded-[28px] p-6 sm:p-10 shadow-sm">
          <h2 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-2">Send Us a Message</h2>
          <p class="text-sm sm:text-base text-[#555555] mb-8">Fill out the form below and our team will respond within 24 hours.</p>

          <form id="contactForm" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div>
                <label for="name" class="block text-sm font-semibold text-[#262626] mb-2">Full Name *</label>
                <input type="text" id="name" name="name" required class="w-full px-4 py-3 rounded-xl bg-[#f7f7f7] border border-[rgba(32,32,32,0.1)] text-[#262626] text-sm focus:outline-none focus:border-[#262626]" placeholder="Enter your full name">
              </div>
              <div>
                <label for="email" class="block text-sm font-semibold text-[#262626] mb-2">Email Address *</label>
                <input type="email" id="email" name="email" required class="w-full px-4 py-3 rounded-xl bg-[#f7f7f7] border border-[rgba(32,32,32,0.1)] text-[#262626] text-sm focus:outline-none focus:border-[#262626]" placeholder="Enter your email address">
              </div>
            </div>

            <div>
              <label for="subject" class="block text-sm font-semibold text-[#262626] mb-2">Subject *</label>
              <select id="subject" name="subject" required class="w-full px-4 py-3 rounded-xl bg-[#f7f7f7] border border-[rgba(32,32,32,0.1)] text-[#262626] text-sm focus:outline-none focus:border-[#262626]">
                <option value="">Select a subject</option>
                <option value="General Inquiry">General Inquiry</option>
                <option value="Technical Support">Technical Support</option>
                <option value="Billing Question">Billing Question</option>
                <option value="Domain Services">Domain Services</option>
                <option value="Sales Inquiry">Sales Inquiry</option>
                <option value="Partnership">Partnership Opportunity</option>
                <option value="Feedback">Feedback &amp; Suggestions</option>
              </select>
            </div>

            <div>
              <label for="message" class="block text-sm font-semibold text-[#262626] mb-2">Your Message *</label>
              <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 rounded-xl bg-[#f7f7f7] border border-[rgba(32,32,32,0.1)] text-[#262626] text-sm focus:outline-none focus:border-[#262626]" placeholder="Tell us how we can help you..."></textarea>
            </div>

            <div>
              <label class="block text-sm font-semibold text-[#262626] mb-2">Security Verification *</label>
              <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" data-callback="onRecaptchaSuccess" data-expired-callback="onRecaptchaExpired" data-error-callback="onRecaptchaError"></div>
              <div id="recaptcha-error" class="hidden mt-2 text-xs font-medium text-red-600">Please complete the reCAPTCHA verification.</div>
              <div id="recaptcha-loading" class="mt-2 text-xs text-[#757575]">Security verification loads automatically above.</div>
            </div>

            <div class="flex items-start gap-3">
              <input type="checkbox" id="consent" name="consent" required class="w-4 h-4 mt-1 rounded border-gray-300 text-[#262626] focus:ring-[#262626]">
              <label for="consent" class="text-xs sm:text-sm text-[#555555]">
                I agree to the <a href="{{ route('privacy.policy') }}" class="text-[#262626] font-semibold underline">privacy policy</a> and <a href="{{ route('terms') }}" class="text-[#262626] font-semibold underline">terms of service</a>. I understand that EaziHost may contact me regarding my inquiry.
              </label>
            </div>

            <button type="submit" id="submitButton" class="ho-btn-lime w-full justify-center disabled:opacity-50 disabled:cursor-not-allowed">
              <span id="submitText">Send Message</span>
              <span id="submitSpinner" class="hidden ml-2"><i class="fas fa-circle-notch fa-spin"></i></span>
            </button>
          </form>

          <div id="formSuccess" class="hidden mt-6 p-4 bg-[#f9fcf5] border border-[#accc54] rounded-2xl">
            <div class="flex items-center gap-3">
              <i class="fas fa-check-circle text-[#3e6b03] text-lg"></i>
              <div>
                <h4 class="font-bold text-[#262626] text-sm">Message Sent Successfully!</h4>
                <p class="text-[#555555] text-xs">Thank you for contacting us. We&apos;ll get back to you within 24 hours.</p>
              </div>
            </div>
          </div>

          <div id="formError" class="hidden mt-6 p-4 bg-red-50 border border-red-200 rounded-2xl">
            <div class="flex items-center gap-3">
              <i class="fas fa-exclamation-circle text-red-600 text-lg"></i>
              <div>
                <h4 class="font-bold text-red-800 text-sm" id="errorTitle">Submission Error</h4>
                <p class="text-red-700 text-xs" id="errorMessage">There was an error sending your message. Please try again.</p>
              </div>
            </div>
          </div>
        </div>

        {{-- Contact Info Column --}}
        <div class="lg:col-span-5 space-y-6">
          <div class="bg-white border border-[rgba(32,32,32,0.08)] rounded-[28px] p-6 sm:p-8 shadow-sm">
            <h2 class="text-2xl font-medium text-[#262626] mb-3">Get In Touch</h2>
            <p class="text-sm text-[#555555] mb-6">Reach EaziHost directly through our support desk, phone, or Nashik office.</p>

            <div class="space-y-5 text-sm">
              <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center shrink-0"><i class="fas fa-map-marker-alt"></i></div>
                <div>
                  <h3 class="font-bold text-[#262626]">Our Location</h3>
                  <p class="text-[#555555]">EaziHost Technologies, Plot No H, 16, MIDC Rd, Near Ambad Gaon, Nashik, Maharashtra 422010</p>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center shrink-0"><i class="fas fa-phone-alt"></i></div>
                <div>
                  <h3 class="font-bold text-[#262626]">Phone Numbers</h3>
                  <p class="text-[#555555]">Sales: +91 8788217891 · Support: +91 8788217891</p>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center shrink-0"><i class="fas fa-envelope"></i></div>
                <div>
                  <h3 class="font-bold text-[#262626]">Email Addresses</h3>
                  <p class="text-[#555555]">General: info@eazihost.com · Support: support@eazihost.com</p>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center shrink-0"><i class="fas fa-clock"></i></div>
                <div>
                  <h3 class="font-bold text-[#262626]">Working Hours</h3>
                  <p class="text-[#555555]">Mon–Fri: 9:00 AM – 6:00 PM · Sat: 10:00 AM – 4:00 PM · 24/7 Ticket Support</p>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-[#262626] text-white rounded-[28px] p-6 sm:p-8">
            <h3 class="text-xl font-medium text-white mb-2">Quick Support Resources</h3>
            <p class="text-sm text-neutral-300 mb-5">Self-service documentation and existing client portal shortcuts.</p>
            <div class="space-y-3 text-sm">
              <a href="{{ route('knowledge-base') }}" class="flex items-center justify-between px-4 py-3 rounded-2xl bg-[#171717] border border-white/10 text-white hover:border-[#caf355]"><span>Knowledge Base</span><i class="fas fa-arrow-right text-[#caf355]"></i></a>
              <a href="https://clients.cloudcarehost.com/dologin.php" class="flex items-center justify-between px-4 py-3 rounded-2xl bg-[#171717] border border-white/10 text-white hover:border-[#caf355]"><span>Submit Support Ticket</span><i class="fas fa-arrow-right text-[#caf355]"></i></a>
              <a href="{{ route('blog') }}" class="flex items-center justify-between px-4 py-3 rounded-2xl bg-[#171717] border border-white/10 text-white hover:border-[#caf355]"><span>EaziHost Blog</span><i class="fas fa-arrow-right text-[#caf355]"></i></a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- 3. MAP SECTION --}}
  <section class="py-16 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-2xl mx-auto mb-10">
        <h2 class="text-3xl font-medium text-[#262626] mb-3">Visit Our Office</h2>
        <p class="text-sm sm:text-base text-[#555555]">Our headquarters in Nashik, Maharashtra, India.</p>
      </div>
      <div class="rounded-3xl overflow-hidden border border-[rgba(32,32,32,0.08)] h-80 sm:h-96">
        <iframe src="https://maps.google.com/maps?q=Nashik,+Maharashtra&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="filter grayscale hover:grayscale-0 transition-all duration-300"></iframe>
      </div>
    </div>
  </section>

  {{-- 4. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="contact-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge"><span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span><span>READY TO GET STARTED?</span></div>
        <h2 id="contact-launch-cta-heading">Launch Your Next Website on EaziHost</h2>
        <p class="launch-cta__subtitle">Join creators and businesses trusting EaziHost for speed, uptime, and human care.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="{{ route('hosting.index') }}"><span>View Hosting Plans</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('domain-name') }}"><span>Get Your Domain</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const contactForm = document.getElementById('contactForm');
    const submitButton = document.getElementById('submitButton');
    const submitText = document.getElementById('submitText');
    const submitSpinner = document.getElementById('submitSpinner');
    const formSuccess = document.getElementById('formSuccess');
    const formError = document.getElementById('formError');
    const errorTitle = document.getElementById('errorTitle');
    const errorMessage = document.getElementById('errorMessage');
    const recaptchaError = document.getElementById('recaptcha-error');
    const consentCheckbox = document.getElementById('consent');

    const mailUsBtn = document.getElementById('mailUsBtn');
    const mailUsModal = document.getElementById('mailUsModal');
    const closeModal = document.getElementById('closeModal');
    const openEmailBtn = document.getElementById('openEmailBtn');
    const copyEmailBtn = document.getElementById('copyEmailBtn');
    const emailAddress = 'info@eazihost.com';

    let recaptchaVerified = false;
    function checkEnableSubmit() {
        submitButton.disabled = !(recaptchaVerified && consentCheckbox.checked);
    }

    window.onRecaptchaSuccess = function () { recaptchaVerified = true; if (recaptchaError) recaptchaError.classList.add('hidden'); checkEnableSubmit(); };
    window.onRecaptchaError = function () { recaptchaVerified = false; if (recaptchaError) recaptchaError.classList.remove('hidden'); checkEnableSubmit(); };
    window.onRecaptchaExpired = function () { recaptchaVerified = false; if (recaptchaError) recaptchaError.classList.remove('hidden'); checkEnableSubmit(); };

    consentCheckbox.addEventListener('change', checkEnableSubmit);
    submitButton.disabled = true;

    if (contactForm) {
        contactForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (!consentCheckbox.checked) {
                errorTitle.textContent = 'Consent Required';
                errorMessage.textContent = 'Please agree to the privacy policy and terms to proceed.';
                formError.classList.remove('hidden');
                return;
            }
            const recaptchaResponse = typeof grecaptcha !== 'undefined' ? grecaptcha.getResponse() : '';
            if (!recaptchaResponse) {
                if (recaptchaError) recaptchaError.classList.remove('hidden');
                return;
            }
            submitText.textContent = 'Sending...';
            submitSpinner.classList.remove('hidden');
            submitButton.disabled = true;
            formSuccess.classList.add('hidden');
            formError.classList.add('hidden');
            if (recaptchaError) recaptchaError.classList.add('hidden');

            try {
                const formData = new FormData(contactForm);
                formData.append('g-recaptcha-response', recaptchaResponse);
                const response = await fetch('{{ route("contact") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });
                const data = await response.json();
                if (response.ok && data.success) {
                    formSuccess.classList.remove('hidden');
                    contactForm.reset();
                    if (typeof grecaptcha !== 'undefined') grecaptcha.reset();
                    recaptchaVerified = false;
                    checkEnableSubmit();
                    setTimeout(() => formSuccess.classList.add('hidden'), 5000);
                } else {
                    throw new Error(data.message || 'Failed to send message');
                }
            } catch (error) {
                errorTitle.textContent = 'Submission Error';
                errorMessage.textContent = error.message || 'There was an error sending your message. Please try again.';
                formError.classList.remove('hidden');
                try { grecaptcha.reset(); } catch (_) {}
                recaptchaVerified = false;
                checkEnableSubmit();
            } finally {
                submitText.textContent = 'Send Message';
                submitSpinner.classList.add('hidden');
            }
        });
    }

    if (mailUsBtn && mailUsModal) {
        mailUsBtn.addEventListener('click', () => mailUsModal.classList.remove('hidden'));
        closeModal?.addEventListener('click', () => mailUsModal.classList.add('hidden'));
        mailUsModal.addEventListener('click', (e) => { if (e.target === mailUsModal) mailUsModal.classList.add('hidden'); });
        openEmailBtn?.addEventListener('click', () => {
            window.location.href = `mailto:${emailAddress}?subject=${encodeURIComponent('Website Inquiry')}`;
            setTimeout(() => mailUsModal.classList.add('hidden'), 400);
        });
        copyEmailBtn?.addEventListener('click', () => {
            navigator.clipboard.writeText(emailAddress).then(() => {
                const orig = copyEmailBtn.innerHTML;
                copyEmailBtn.innerHTML = '<i class="fas fa-check mr-2"></i> Copied!';
                setTimeout(() => { copyEmailBtn.innerHTML = orig; }, 2000);
            }).catch(() => alert('Email: ' + emailAddress));
        });
    }
});
</script>

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "LocalBusiness",
  "name": "EaziHost Technologies",
  "url": "{{ url()->current() }}",
  "image": "{{ asset('images/cloudcare-newlogo.jpg') }}",
  "telephone": "+91 8788217891",
  "email": "info@eazihost.com",
  "address": {
    "@@type": "PostalAddress",
    "streetAddress": "Plot No H 16, MIDC Rd, Near Ambad Gaon",
    "addressLocality": "Nashik",
    "addressRegion": "Maharashtra",
    "postalCode": "422010",
    "addressCountry": "IN"
  }
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    { "@@type": "Question", "name": "How can I contact EaziHost support?", "acceptedAnswer": { "@@type": "Answer", "text": "You can contact us via support ticket, phone, email, or the contact form on this page." } },
    { "@@type": "Question", "name": "What is your support phone number?", "acceptedAnswer": { "@@type": "Answer", "text": "You can call us at +91 8788217891 for sales or support inquiries." } },
    { "@@type": "Question", "name": "Where is EaziHost located?", "acceptedAnswer": { "@@type": "Answer", "text": "We are located at Plot No H 16, MIDC Road, Nashik, Maharashtra 422010, India." } }
  ]
}
</script>
@endpush
</x-user-layout>
