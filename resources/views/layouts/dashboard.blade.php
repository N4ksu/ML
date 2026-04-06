<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'MLBB Patch Tracker') }}</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 0.5rem; }
        .alert-success { background: rgba(34, 197, 94, 0.2); color: #22c55e; border: 1px solid #22c55e; }
        .alert-danger { background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; }
    </style>
    @yield('head')
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            PatchTracker
        </div>
        <ul class="nav-links">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Home
                </a>
            </li>
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('admin.heroes.index') }}" class="nav-link {{ request()->routeIs('admin.heroes.*') ? 'active' : '' }}">
                            <i class="fas fa-shield-halved"></i> Hero Mgmt
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.patches.index') }}" class="nav-link {{ request()->routeIs('admin.patches.*') ? 'active' : '' }}">
                            <i class="fas fa-file-lines"></i> Patch Mgmt
                        </a>
                    </li>
                @endif
            @endauth
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-magnifying-glass"></i> Draft Assistant
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.patch-changes.index') }}" class="nav-link {{ request()->is('admin/patch-changes*') ? 'active' : '' }}">
                    <i class="fas fa-bolt"></i> Patch Changes
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.hero-counters.index') }}" class="nav-link {{ request()->is('admin/hero-counters*') ? 'active' : '' }}">
                    <i class="fas fa-crosshairs"></i> Counter Mgmt
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.hero-synergies.index') }}" class="nav-link {{ request()->is('admin/hero-synergies*') ? 'active' : '' }}">
                    <i class="fas fa-handshake"></i> Synergy Mgmt
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('patches.index') }}" class="nav-link">
                    <i class="fas fa-chart-line"></i> Public Viewer
                </a>
            </li>
        </ul>
        
        <div class="logout-container">
             <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <main class="main-content">
        <header class="top-bar">
            <h1>@yield('title', 'Dashboard')</h1>
            <div class="user-info">
                <span>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <script>
        // Simple sidebar toggle for mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }
    </script>
</body>
</html>
