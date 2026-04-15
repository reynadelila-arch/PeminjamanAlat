<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body{
            min-height:100vh;
            font-family:'Poppins',sans-serif;

            background:
                radial-gradient(900px at 20% 20%, #fbc2eb55, transparent 60%),
                radial-gradient(800px at 80% 70%, #78a3eb55, transparent 60%),
                linear-gradient(135deg,#e9eef7,#dbe4f3);
        }

        .glass{
            background:rgba(255,255,255,0.6);
            backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,0.7);
            border-radius:20px;
            box-shadow:0 15px 35px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

    <div class="min-h-screen flex flex-col items-center justify-center px-4">

        <div class="mb-8">
            <a href="/">
                <x-application-logo class="w-16 h-16 fill-current text-indigo-400" />
            </a>
        </div>

        <div class="glass w-full max-w-md px-8 py-8">
            {{ $slot }}
        </div>

    </div>

</body>
</html>
