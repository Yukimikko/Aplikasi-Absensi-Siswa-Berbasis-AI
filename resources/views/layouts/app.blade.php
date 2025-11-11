<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Absensi Siswa')</title>
    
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
    </style>
</head>
<body>
    @yield('content')
    
    <!-- Template JS akan di-import di sini nanti -->
    @stack('scripts')
</body>
</html>

