<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'ParkirKu') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center
    bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900
">

    <!-- PATTERN HALUS -->
    <div class="absolute inset-0 opacity-10
        bg-[radial-gradient(#ffffff_1px,transparent_1px)]
        [background-size:40px_40px]">
    </div>

    <!-- AUTH CARD -->
    <div class="relative z-10 w-full max-w-md rounded-2xl
        bg-blue-950/80 backdrop-blur-xl
        shadow-2xl p-8 text-white
    ">
        {{ $slot }}
    </div>

</body>
</html>
