<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Cloud Care Host'); ?></title>
    <meta name="description"
        content="<?php echo $__env->yieldContent('meta_description', 'Cloud Care Host provides fast, secure, and affordable web hosting services with free SSL, 99.9% uptime guarantee, and easy domain registration. Start your online journey today with Cloud Care Host.'); ?>">
    <meta name="author" content="<?php echo $__env->yieldContent('meta_author', 'Cloud Care Host'); ?>">
    <meta name="title" content="<?php echo $__env->yieldContent('meta_title', 'Cloud Care Host'); ?>">
    <!-- Favicon -->
    <link rel="icon" href="/favicon-cloud.png" type="image/png">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700|montserrat:400,500,600,700"
        rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        /* ============================================
           CloudCareHost Dark Theme Design System
           ============================================ */

        :root {
            --cc-bg-primary: #000000;
            --cc-bg-secondary: #080808;
            --cc-bg-card: #0d0d0d;
            --cc-border: rgba(255, 255, 255, 0.08);
            --cc-accent: #ea580c;
            --cc-accent-light: #f97316;
            --cc-accent-glow: rgba(249, 115, 22, 0.15);
            --cc-text-primary: #ffffff;
            --cc-text-secondary: #a3a3a3;
            --cc-text-muted: #525252;
        }

        /* Float animation */
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        /* Subtle glow pulse */
        @keyframes glowPulse {
            0%, 100% { box-shadow: 0 0 20px rgba(249, 115, 22, 0.1); }
            50% { box-shadow: 0 0 40px rgba(249, 115, 22, 0.2); }
        }

        .hero-glow {
            background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(249, 115, 22, 0.08) 0%, transparent 70%);
        }

        /* Custom container class */
        .container {
            @apply w-full max-w-[1200px] mx-auto px-4;
        }

        /* Custom section padding */
        section {
            @apply py-20;
        }

        /* Custom font family for Montserrat */
        .font-montserrat {
            font-family: 'Montserrat', sans-serif;
        }

        /* Dark card style */
        .dark-card {
            background: var(--cc-bg-card);
            border: 1px solid var(--cc-border);
            border-radius: 1rem;
            transition: all 0.3s ease;
        }
        .dark-card:hover {
            border-color: rgba(249, 115, 22, 0.3);
            box-shadow: 0 0 30px rgba(249, 115, 22, 0.08);
            transform: translateY(-2px);
        }

        /* Faint section divider */
        .section-dark { background: var(--cc-bg-primary); }
        .section-darker { background: var(--cc-bg-secondary); }

        /* Billing toggle dark */
        .billing-toggle-dark {
            background: rgba(13, 13, 13, 0.8) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 9999px !important;
            padding: 6px !important;
            display: inline-flex !important;
            gap: 8px !important;
            align-items: center !important;
        }
        .billing-toggle-dark .billing-btn {
            padding: 0.6rem 1.5rem !important;
            border-radius: 9999px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            color: #a3a3a3 !important;
            background: #141414 !important;
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            cursor: pointer !important;
            font-size: 0.875rem !important;
            line-height: 1.25rem !important;
            box-shadow: none !important;
        }
        .billing-toggle-dark .billing-btn:hover {
            color: white !important;
            background: #1e1e1e !important;
        }
        .billing-toggle-dark .billing-btn.active,
        .billing-toggle-dark .billing-btn.bg-orange-600,
        .billing-toggle-dark .billing-btn.bg-orange-600 {
            background: var(--cc-accent, #ea580c) !important;
            color: white !important;
            border: 1px solid rgba(234, 88, 12, 0.3) !important;
            box-shadow: 0 0 15px rgba(234, 88, 12, 0.3) !important;
        }
        .billing-toggle-dark .billing-btn.bg-transparent {
            background: #141414 !important;
            color: #a3a3a3 !important;
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
        }
        .billing-toggle-dark .billing-btn.bg-transparent:hover {
            color: white !important;
            background: #1e1e1e !important;
        }

        /* Plan card dark */
        .plan-card-dark {
            background: var(--cc-bg-card);
            border: 1px solid var(--cc-border);
            border-radius: 1.5rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .plan-card-dark:hover {
            border-color: rgba(249, 115, 22, 0.4);
            box-shadow: 0 4px 40px rgba(249, 115, 22, 0.1);
            transform: translateY(-4px);
        }

        /* Accent button */
        .btn-accent {
            background: linear-gradient(135deg, #ea580c, #f97316);
            color: white;
            padding: 0.625rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-block;
            text-align: center;
        }
        .btn-accent:hover {
            background: linear-gradient(135deg, #c2410c, #ea580c);
            box-shadow: 0 0 25px rgba(249, 115, 22, 0.3);
            transform: translateY(-1px);
        }

        /* Feature icon circle */
        .feature-icon {
            width: 4rem;
            height: 4rem;
            background: rgba(249, 115, 22, 0.1);
            border: 1px solid rgba(249, 115, 22, 0.2);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cc-accent-light);
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        /* Stats banner */
        .stats-banner {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.1) 0%, rgba(30, 41, 59, 0.8) 100%);
            border: 1px solid var(--cc-border);
        }

        /* Smooth scroll */
        html { scroll-behavior: smooth; }

        /* Tech scroll */
        .tech-scroll-container {
            overflow: hidden;
            position: relative;
        }
        .tech-scroll {
            display: flex;
            gap: 2rem;
            animation: scroll 30s linear infinite;
        }
        .tech-scroll:hover { animation-play-state: paused; }
        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .tech-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 80px;
        }
        .tech-icon {
            width: 50px;
            height: 50px;
            background: var(--cc-bg-card);
            border: 1px solid var(--cc-border);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }
        .tech-icon:hover {
            border-color: var(--cc-accent);
            box-shadow: 0 0 15px var(--cc-accent-glow);
        }
        .tech-name {
            font-size: 0.75rem;
            color: var(--cc-text-secondary);
        }

        /* Form inputs dark */
        .input-dark {
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid var(--cc-border);
            color: var(--cc-text-primary);
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        .input-dark:focus {
            border-color: var(--cc-accent);
            box-shadow: 0 0 0 3px var(--cc-accent-glow);
            outline: none;
        }
        .input-dark::placeholder {
            color: var(--cc-text-muted);
        }

        /* Discount badge */
        .discount-badge.hidden {
            display: none !important;
        }
    </style>
    <!-- Scripts -->
    <!--  -->
</head>

<body class="font-sans antialiased" style="background-color: #000000; color: #ffffff;">
    <!-- Top Bar -->
    <?php echo $__env->make('user.partials.top-bar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Navigation -->
    <?php echo $__env->make('user.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Page Content -->
    <main>
        <?php echo e($slot); ?>

    </main>

    <!-- Footer -->
    <?php echo $__env->make('user.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Back to Top Button -->
    <div class="flex flex-col gap-2 justify-center items-center absolute bottom-20 right-8">

        <!-- <a href="#"
            class="fixed bottom-[88px]  w-12 h-12 bg-orange-600 text-white rounded-full flex items-center justify-center opacity-0 invisible transition-all duration-300 z-50 hover:bg-orange-700 hover:-translate-y-1"
            id="backToTop">
            <i class="fas fa-arrow-up"></i>
        </a> -->
        <?php if (isset($component)) { $__componentOriginal662fac80dd7ea9f5f1f2fae88b808dd2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal662fac80dd7ea9f5f1f2fae88b808dd2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chatbot','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chatbot'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal662fac80dd7ea9f5f1f2fae88b808dd2)): ?>
<?php $attributes = $__attributesOriginal662fac80dd7ea9f5f1f2fae88b808dd2; ?>
<?php unset($__attributesOriginal662fac80dd7ea9f5f1f2fae88b808dd2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal662fac80dd7ea9f5f1f2fae88b808dd2)): ?>
<?php $component = $__componentOriginal662fac80dd7ea9f5f1f2fae88b808dd2; ?>
<?php unset($__componentOriginal662fac80dd7ea9f5f1f2fae88b808dd2); ?>
<?php endif; ?>
    </div>
    <?php $__env->startPush('scripts'); ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const chatbotContainer = document.getElementById('chatbot-container');
                const openChatbot = document.getElementById('open-chatbot');
                const closeChatbot = document.getElementById('close-chatbot');
                const chatForm = document.getElementById('chatbot-form');
                const chatInput = document.getElementById('chatbot-input');
                const chatMessages = document.getElementById('chat-messages');

                if (!openChatbot || !closeChatbot || !chatForm || !chatInput || !chatMessages) return;

                // Toggle chatbot visibility
                openChatbot.addEventListener('click', () => {
                    chatbotContainer.classList.toggle('hidden');
                });

                closeChatbot.addEventListener('click', () => {
                    chatbotContainer.classList.add('hidden');
                });

                // Handle form submission
                chatForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    const message = chatInput.value.trim();

                    if (message) {
                        // Add user message
                        addMessage(message, 'user');
                        chatInput.value = '';

                        // Simulate bot response (in a real app, you'd call an API)
                        setTimeout(() => {
                            addMessage("I'm a simple bot. In a real implementation, I would connect to a chatbot service or API.", 'bot');
                        }, 1000);
                    }
                });

                function addMessage(text, sender) {
                    const messageDiv = document.createElement('div');
                    messageDiv.className = `flex ${sender === 'user' ? 'justify-end' : 'justify-start'}`;

                    const bubbleDiv = document.createElement('div');
                    bubbleDiv.className = `rounded-lg p-3 max-w-[80%] ${sender === 'user' ? 'bg-orange-600 text-white' : 'bg-gray-800 text-gray-200'
                        }`;
                    bubbleDiv.textContent = text;

                    messageDiv.appendChild(bubbleDiv);
                    chatMessages.appendChild(messageDiv);
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }
            });
        </script>
    <?php $__env->stopPush(); ?>
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/68cae78c4318b419244f3468/1j5p8s04t';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-KNXQTHM01H"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-KNXQTHM01H');
    </script>
    <?php echo $__env->yieldPushContent('schema'); ?>
 <?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "CloudCareHost",
  "url": "<?php echo e(url('/')); ?>",
  "logo": "<?php echo e(asset('images/logo.png')); ?>",
  "description": "CloudCareHost is a next-generation hosting provider delivering fast, secure and affordable hosting solutions worldwide.",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Plot No H 16, MIDC Rd, Near Ambad Gaon",
    "addressLocality": "Nashik",
    "addressRegion": "Maharashtra",
    "postalCode": "422010",
    "addressCountry": "IN"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+91 8788217891",
    "contactType": "customer support",
    "availableLanguage": ["English", "Hindi"]
  },
  "sameAs": [
    "https://www.facebook.com/people/Cloudcarehost/61582345975481/?rdid=fdB1s43WYREAAgv2&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F1BYMmk2GUJ%2F",
    "https://www.instagram.com/cloudcarehost/",
    "https://www.linkedin.com/company/cloud-care-host/"
  ]
}
</script>
<?php $__env->stopPush(); ?>

</body>

</html><?php /**PATH C:\xampp\htdocs\website\resources\views/layouts/userapp.blade.php ENDPATH**/ ?>