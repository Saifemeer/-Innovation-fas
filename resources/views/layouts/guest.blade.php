
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-[#00C161] to-[#00a855] min-h-screen flex flex-col sm:justify-center items-center">

    <!-- Header -->
    <div class="text-center mb-6 mt-8">
        <h1 class="text-4xl font-extrabold text-white drop-shadow-md">Welcome</h1>
        <p class="text-green-100 text-sm">Login or create an account to continue</p>
    </div>

    <!-- Auth Card -->
    <div class="w-full sm:max-w-md mt-4 px-8 py-6 bg-white rounded-2xl shadow-2xl border border-green-200 transform transition duration-300 hover:scale-[1.02] opacity-0 translate-y-5" id="auth-card">
        {{ $slot }}
    </div>

    <!-- Simple Fade-in Animation -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const card = document.getElementById("auth-card");
            if(card){
                setTimeout(() => {
                    card.classList.remove("opacity-0", "translate-y-5");
                    card.classList.add("transition", "duration-700", "ease-out", "opacity-100", "translate-y-0");
                }, 150);
            }
        });
    </script>
</body>
</html>

