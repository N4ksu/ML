<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MLBB Patch Tracker')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#1e293b',
                        dark: '#0f172a',
                        card: '#1e293b',
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #0f172a;
            color: #f8fafc;
        }

        .glass {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.3);
        }

        .hero-card {
            transition: all 0.3s ease;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="glass sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="/"
                            class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-cyan-300">
                            MLBB Tracker
                        </a>
                        <div class="hidden sm:ml-10 sm:flex sm:space-x-8">
                            <a href="{{ route('heroes.index') }}"
                                class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium border-b-2 {{ request()->routeIs('heroes.*') ? 'border-blue-500 text-white' : 'border-transparent' }}">Heroes</a>
                            <a href="{{ route('patches.index') }}"
                                class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium border-b-2 {{ request()->routeIs('patches.*') ? 'border-blue-500 text-white' : 'border-transparent' }}">Patches</a>
                            <a href="{{ route('draft.index') }}"
                                class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium border-b-2 {{ request()->routeIs('draft.index') ? 'border-blue-500 text-white' : 'border-transparent' }}">Draft
                                Assistant</a>
                            @auth
                                <a href="{{ route('draft.history') }}"
                                    class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium border-b-2 {{ request()->routeIs('draft.history') ? 'border-blue-500 text-white' : 'border-transparent' }}">My
                                    Drafts</a>
                            @endauth
                        </div>
                    </div>
                    <div class="flex items-center">
                        @auth
                            <a href="{{ route('dashboard') }}" class="text-sm text-gray-300 hover:text-white">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm text-gray-300 hover:text-white">Log in</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-grow py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="glass mt-auto py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-400 text-sm">
                &copy; {{ date('Y') }} MLBB Patch Tracker ni Perds.
            </div>
        </footer>
    </div>
</body>

</html>