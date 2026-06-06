<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CloudCareHost') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700|montserrat:400,500,600,700" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
            100% {
                transform: translateY(0px);
            }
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
    </style>
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <!-- Top Bar -->
    @include('user.partials.top-bar')

    <!-- Navigation -->
    @include('user.partials.navigation')

    <!-- Auth Main Content -->
    <main class="min-h-[70vh] flex flex-col justify-center items-center py-12 px-4 bg-gradient-to-br from-indigo-50/50 via-white to-purple-50/50">
        <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-white shadow-xl border border-purple-100 rounded-3xl">
            <!-- Branded Logo Header inside auth card -->
            <div class="flex flex-col items-center mb-6">
                <a href="/">
                    <img src="{{ asset('images/logo.png') }}" alt="CloudCareHost Logo" class="h-12 w-auto mb-2" onerror="this.src='/logo.png'; this.onerror=null;">
                </a>
                <h2 class="text-xl font-bold font-montserrat text-gray-800">Welcome back</h2>
                <p class="text-sm text-gray-500 mt-1">Please enter your credentials to access your account</p>
            </div>
            
            {{ $slot }}
        </div>
    </main>

    <!-- Footer -->
    @include('user.partials.footer')

    <!-- Live Chat & Analytics scripts -->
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