<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Cloud Care Host'); ?></title>
    <meta name="description"
        content="<?php echo $__env->yieldContent('meta_description', 'Cloud Care Host provides fast, secure, and affordable web hosting services with free SSL, 99.9% uptime guarantee, and easy domain registration. Start your online journey today with Cloud Care Host.'); ?>">
    <meta name="author" content="<?php echo $__env->yieldContent('meta_author', 'Cloud Care Host'); ?>">
    <meta name="title" content="<?php echo $__env->yieldContent('meta_title', 'Cloud Care Host'); ?>">

    <link rel="icon" href="/favicon-cloud.png" type="image/png">

    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <?php echo $__env->make('partials.design-system-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Tailwind v4 via CDN (after tokens & @theme) -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="font-sans antialiased bg-white text-gray-900">
    <?php echo $__env->make('user.partials.top-bar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('user.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main><?php echo e($slot); ?></main>

    <?php echo $__env->make('user.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="flex flex-col gap-2 justify-center items-center absolute bottom-20 right-8">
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

                openChatbot.addEventListener('click', () => {
                    chatbotContainer.classList.toggle('hidden');
                });

                closeChatbot.addEventListener('click', () => {
                    chatbotContainer.classList.add('hidden');
                });

                chatForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    const message = chatInput.value.trim();

                    if (message) {
                        addMessage(message, 'user');
                        chatInput.value = '';

                        setTimeout(() => {
                            addMessage("I'm a simple bot. In a real implementation, I would connect to a chatbot service or API.", 'bot');
                        }, 1000);
                    }
                });

                function addMessage(text, sender) {
                    const messageDiv = document.createElement('div');
                    messageDiv.className = `flex ${sender === 'user' ? 'justify-end' : 'justify-start'}`;

                    const bubbleDiv = document.createElement('div');
                    bubbleDiv.className = `rounded-lg p-3 max-w-[80%] ${sender === 'user' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-800'}`;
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

</html>
<?php /**PATH C:\xampp\htdocs\website\resources\views/layouts/userapp.blade.php ENDPATH**/ ?>