<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - Absensi Siswa')</title>
    
    <!-- Template CSS akan di-import di sini nanti -->
    @stack('styles')
    
    <style>
        /* Basic styles - akan diganti dengan template nanti */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
        
        .navbar {
            background: #333;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 1rem;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div>
            <a href="{{ route('dashboard') }}" style="color: white; text-decoration: none; font-weight: bold; font-size: 1.1rem;">
                Absensi Siswa
            </a>
        </div>
        <div>
            <a href="{{ route('dashboard') }}" style="color: white; text-decoration: none; margin-right: 1rem;">
                Dashboard
            </a>
            <span>{{ Auth::user()->nama ?? 'User' }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; cursor: pointer; margin-left: 1rem;">
                    Logout
                </button>
            </form>
        </div>
    </nav>
    
    <div class="container">
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 1rem; margin-bottom: 1rem; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div style="background: #f8d7da; color: #721c24; padding: 1rem; margin-bottom: 1rem; border-radius: 4px;">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </div>
    
    <!-- Template JS akan di-import di sini nanti -->
    @stack('scripts')
</body>
</html>

