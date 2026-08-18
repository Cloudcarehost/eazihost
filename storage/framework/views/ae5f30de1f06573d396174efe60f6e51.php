<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo e(config('app.name', 'CloudCareHost')); ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <?php echo $__env->make('partials.design-system-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="font-sans antialiased bg-white text-gray-900">
    <?php echo $__env->make('user.partials.top-bar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('user.partials.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="min-h-[70vh] flex flex-col justify-center items-center py-12 px-4 bg-gradient-to-br from-sky-50 via-white to-white">
        <div class="w-full sm:max-w-md mt-6 px-8 py-8 shadow-xl border border-sky-100 rounded-3xl bg-white">
            <div class="flex flex-col items-center mb-6">
                <a href="/">
                    <img src="<?php echo e(asset('images/cloudcare-logo.png')); ?>" alt="CloudCareHost Logo" class="h-12 w-auto mb-2"
                        onerror="this.src='/images/cloudcare-logo.png'; this.onerror=null;">
                </a>
                <h2 class="text-xl font-bold font-poppins text-gray-800">Welcome back</h2>
                <p class="text-sm text-gray-500 mt-1">Please enter your credentials to access your account</p>
            </div>
            <?php echo e($slot); ?>

        </div>
    </main>

    <?php echo $__env->make('user.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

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
<?php /**PATH C:\xampp\htdocs\website\resources\views/layouts/guest.blade.php ENDPATH**/ ?>