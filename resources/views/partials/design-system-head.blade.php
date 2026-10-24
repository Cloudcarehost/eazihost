{{-- Centralized design system — load on every layout --}}
<link href="{{ asset('css/design-tokens.css') }}?v=20261014-billing-pills" rel="stylesheet">
<link href="{{ asset('css/site-components.css') }}?v=20261014-billing-pills" rel="stylesheet">
<link href="{{ asset('css/mobile-responsive.css') }}?v=20261004" rel="stylesheet">

<style type="text/tailwindcss">
    @theme {
        --color-primary: #0ea5e9;
        --color-primary-hover: #0284c7;
        --color-primary-light: #38bdf8;
        --color-sky-50: #f0f9ff;
        --color-sky-100: #e0f2fe;
        --color-sky-200: #bae6fd;
        --color-sky-400: #38bdf8;
        --color-sky-500: #0ea5e9;
        --color-sky-600: #0284c7;
        --color-gray-50: #f8fafc;
        --color-gray-100: #f3f4f6;
        --color-gray-200: #e5e7eb;
        --color-gray-300: #e2e8f0;
        --color-gray-500: #6b7280;
        --color-gray-600: #4b5563;
        --color-gray-700: #374151;
        --color-gray-800: #1f2937;
        --color-gray-900: #111827;
        --font-sans: 'Poppins', sans-serif;
        --font-poppins: 'Poppins', sans-serif;
    }
</style>
