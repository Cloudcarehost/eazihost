<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('images/fevicon new 1.png') }}?v={{ time() }}" type="image/png">
    <title>{{ config('app.name', 'CloudCareHost') }}</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    @include('modern.partials.design-system-head')
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="font-sans antialiased bg-white text-gray-900">
    @include('user.partials.top-bar')
    @include('user.partials.navigation')

    <main class="min-h-[70vh] flex flex-col justify-center items-center py-12 px-4 bg-gradient-to-br from-sky-50 via-white to-white">
        <div class="w-full sm:max-w-md mt-6 px-8 py-8 shadow-xl border border-sky-100 rounded-3xl bg-white">
            <div class="flex flex-col items-center justify-center mb-8 w-full text-center">
                <a href="/" class="flex justify-center items-center w-full">
                    <img src="{{ asset('images/cloudcarehost-logo.jpeg') }}" alt="CloudCareHost Logo" class="h-20 md:h-24 w-auto mb-4 object-contain mx-auto"
                        onerror="this.src='/images/cloudcarehost-logo.jpeg'; this.onerror=null;">
                </a>
                <h2 class="text-xl font-bold font-poppins text-gray-800">Welcome back</h2>
                <p class="text-sm text-gray-500 mt-1">Please enter your credentials to access your account</p>
            </div>
            {{ $slot }}
        </div>
    </main>

    @include('user.partials.footer')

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
</body>

</html>
