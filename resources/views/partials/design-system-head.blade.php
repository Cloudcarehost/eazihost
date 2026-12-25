{{-- Centralized design system — load on every layout --}}
<link rel="preconnect" href="https://api.fontshare.com" crossorigin>
<link href="https://api.fontshare.com/v2/css?f[]=satoshi@300,400,500,700,900&display=swap" rel="stylesheet">
<link href="{{ asset('css/design-tokens.css') }}?v={{ filemtime(public_path('css/design-tokens.css')) }}" rel="stylesheet">
<link href="{{ asset('css/site-components.css') }}?v={{ filemtime(public_path('css/site-components.css')) }}" rel="stylesheet">
<link href="{{ asset('css/mobile-responsive.css') }}?v={{ filemtime(public_path('css/mobile-responsive.css')) }}" rel="stylesheet">

<style type="text/tailwindcss">
    @theme {
        --color-primary: #caf355;
        --color-primary-hover: #b8e340;
        --color-primary-light: #e5f0c9;
        --color-primary-400: #caf355;
        --color-colors-neutral-25: #ffffff;
        --color-colors-neutral-50: #f7f7f7;
        --color-colors-neutral-100: #ededed;
        --color-colors-neutral-200: #d9d9d9;
        --color-colors-neutral-500: #757575;
        --color-colors-neutral-600: #555555;
        --color-colors-neutral-700: #434343;
        --color-colors-neutral-800: #262626;
        --color-colors-neutral-900: #131313;
        --color-colors-primary-100: #e5f0c9;
        --color-colors-primary-400: #accc54;
        --color-colors-primary-700: #77a020;
        --color-colors-primary-900: #3e6b03;
        --color-colors-secondary-900: #1a2617;
        --color-colors-translucent-dark-2: rgba(32, 32, 32, 0.02);
        --color-colors-translucent-dark-4: rgba(32, 32, 32, 0.04);
        --color-colors-translucent-dark-8: rgba(32, 32, 32, 0.08);
        --color-colors-translucent-dark-16: rgba(32, 32, 32, 0.16);
        --color-colors-translucent-dark-72: rgba(32, 32, 32, 0.72);
        --color-colors-translucent-light-4: rgba(255, 255, 255, 0.04);
        --color-colors-translucent-light-8: rgba(255, 255, 255, 0.08);
        --color-colors-translucent-light-16: rgba(255, 255, 255, 0.16);
        --color-colors-translucent-light-24: rgba(255, 255, 255, 0.24);
        --color-colors-translucent-light-72: rgba(255, 255, 255, 0.72);
        --color-colors-translucent-light-92: rgba(255, 255, 255, 0.92);
        --color-sky-50: #f9fcf5;
        --color-sky-100: #e5f0c9;
        --color-sky-200: #d9f19b;
        --color-sky-400: #accc54;
        --color-sky-500: #77a020;
        --color-sky-600: #3e6b03;
        --color-gray-50: #f7f7f7;
        --color-gray-100: #ededed;
        --color-gray-200: #d9d9d9;
        --color-gray-300: #c4c4c4;
        --color-gray-500: #757575;
        --color-gray-600: #555555;
        --color-gray-700: #434343;
        --color-gray-800: #262626;
        --color-gray-900: #131313;
        --font-sans: 'Satoshi', sans-serif;
        --font-poppins: 'Satoshi', sans-serif;
    }
</style>
