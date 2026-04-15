<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body{
            min-height:100vh;
            font-family:'Poppins',sans-serif;

            background:
                radial-gradient(900px at 20% 20%, #fbc2eb55, transparent 60%),
                radial-gradient(800px at 80% 70%, #78a3eb55, transparent 60%),
                linear-gradient(135deg,#e9eef7,#dbe4f3);

            color:#334155;
        }

        .glass{
            background:rgba(255,255,255,0.55);
            backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,0.6);
            border-radius:20px;
            box-shadow:0 15px 35px rgba(0,0,0,0.08);
            transition:.3s ease;
        }

        .glass:hover{
            transform:translateY(-4px);
        }

        h1,h2,h3,h4,h5,h6{
            color:#1e293b;
        }

        p,span,div{
            color:#475569;
        }

        a{
            color:#5b7be3;
        }

        a:hover{
            color:#3b5bdb;
        }
    </style>
</head>

<body class="antialiased">

    @include('layouts.navigation')

    @isset($header)
        <header class="glass mx-6 mt-4 px-6 py-4 rounded-xl shadow-sm">
            {{ $header }}
        </header>
    @endisset

    <main class="max-w-screen-2xl mx-auto px-6 py-8">
        {{ $slot }}
    </main>

</body>
</html>
