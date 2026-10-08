<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    @include('partials.search-indexing')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $pageTitle = $meta['title'] ?? 'Cloud Care Host';
        $pageDescription = $meta['description'] ?? 'Cloud Care Host provides fast, secure, and affordable web hosting services with free SSL, 99.9% uptime guarantee, and easy domain registration. Start your online journey today with Cloud Care Host.';
        $pageCanonical = \App\Support\CanonicalUrl::forRequest(request(), $meta['canonical'] ?? null);
        $pageImage = $meta['image'] ?? asset('images/cloudcarehost-logo.jpeg');
        $pageType = $meta['type'] ?? 'website';
        $socialTitle = ($meta['og_title'] ?? null) ?: $pageTitle;
        $socialDescription = ($meta['og_description'] ?? null) ?: $pageDescription;
    @endphp
    <link rel="canonical" href="{{ $pageCanonical }}">
    @include('partials.social-image')

    <title>@yield('title', 'CloudCareHost')</title>
    <meta name="description"
        content="@yield('meta_description', 'CloudCareHost provides fast, secure, and affordable web hosting services with free SSL, 99.9% uptime guarantee, and easy domain registration. Start your online journey today with CloudCareHost.')">
    <meta name="author" content="@yield('meta_author', 'CloudCareHost')">
    <meta name="title" content="@yield('meta_title', 'CloudCareHost')">

    <link rel="icon" href="{{ asset('images/fevicon new 1.png') }}?v={{ time() }}" type="image/png">

    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700,800,900" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    @include('partials.design-system-head')

    <!-- Tailwind v4 via CDN (after tokens & @theme) -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="font-sans antialiased bg-white text-gray-900">
    @include('user.partials.top-bar')
    @include('user.partials.navigation')

    <main class="cch-public-content {{ request()->routeIs('domain-name') ? 'cch-domain-page' : '' }}">{!! app(\App\Services\PublicPagePresentationService::class)->prepare((string) $slot) !!}</main>
    <link rel="stylesheet" href="{{ asset('css/public-page-consistency.css') }}?v=20261005-mobile-cta">
    <script src="{{ asset('js/public-page-contrast.js') }}?v=20261008-palette" defer></script>

    <link rel="stylesheet" href="{{ asset('css/shared-faq.css') }}?v=1">
    <script src="{{ asset('js/shared-faq.js') }}?v=1" defer></script>

    @include('user.partials.footer')

    <div class="flex flex-col gap-2 justify-center items-center absolute bottom-20 right-8">
        <x-chatbot />
    </div>

    @push('scripts')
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
    @endpush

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

    @include('partials.page-schema')
    @stack('schema')
</body>

</html>
