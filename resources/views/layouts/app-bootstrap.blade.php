<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login - Absensi Siswa')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Nova Template CSS (akan diganti dengan file lokal setelah template di-extract) -->
    @if(file_exists(public_path('assets/css/nova.css')))
        <link href="{{ asset('assets/css/nova.css') }}" rel="stylesheet">
    @endif
    
    <!-- Custom styles -->
    @stack('styles')
</head>
<body class="bg-light">
    @yield('content')
    
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Nova Template JS -->
    @if(file_exists(public_path('assets/js/nova.js')))
        <script src="{{ asset('assets/js/nova.js') }}"></script>
    @endif
    
    <!-- Custom scripts -->
    @stack('scripts')
</body>
</html>

