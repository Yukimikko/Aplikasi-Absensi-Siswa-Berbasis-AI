@extends('layouts.app')

@section('title', 'Login & Register - Absensi Siswa')

@section('content')
<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f5f5f5;">
    <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 450px;">
        <!-- Tabs -->
        <div style="display: flex; margin-bottom: 2rem; border-bottom: 2px solid #e0e0e0;">
            <button 
                id="loginTab" 
                onclick="showLogin()" 
                style="flex: 1; padding: 0.75rem; background: none; border: none; border-bottom: 2px solid #007bff; color: #007bff; font-weight: 600; cursor: pointer; font-size: 1rem;"
            >
                Login
            </button>
            <button 
                id="registerTab" 
                onclick="showRegister()" 
                style="flex: 1; padding: 0.75rem; background: none; border: none; border-bottom: 2px solid transparent; color: #666; font-weight: 600; cursor: pointer; font-size: 1rem;"
            >
                Register
            </button>
        </div>

        <!-- Login Form -->
        <div id="loginForm" style="display: block;">
            <h2 style="text-align: center; margin-bottom: 2rem; color: #333;">Login</h2>
            
            @if($errors->any() && !session('register_errors'))
                <div style="background: #f8d7da; color: #721c24; padding: 0.75rem; margin-bottom: 1rem; border-radius: 4px;">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div style="margin-bottom: 1rem;">
                    <label for="login_email" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Email</label>
                    <input 
                        type="email" 
                        id="login_email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required 
                        autofocus
                        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
                        placeholder="Masukkan email Anda"
                    >
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label for="login_password" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Password</label>
                    <input 
                        type="password" 
                        id="login_password" 
                        name="password" 
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
                        placeholder="Masukkan password Anda"
                    >
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input 
                            type="checkbox" 
                            name="remember" 
                            style="margin-right: 0.5rem;"
                        >
                        <span style="color: #666;">Ingat saya</span>
                    </label>
                </div>
                
                <button 
                    type="submit" 
                    style="width: 100%; padding: 0.75rem; background: #007bff; color: white; border: none; border-radius: 4px; font-size: 1rem; font-weight: 500; cursor: pointer; transition: background 0.3s;"
                    onmouseover="this.style.background='#0056b3'"
                    onmouseout="this.style.background='#007bff'"
                >
                    Login
                </button>
            </form>
        </div>

        <!-- Register Form -->
        <div id="registerForm" style="display: none;">
            <h2 style="text-align: center; margin-bottom: 2rem; color: #333;">Register</h2>
            
            @if($errors->any() && session('register_errors'))
                <div style="background: #f8d7da; color: #721c24; padding: 0.75rem; margin-bottom: 1rem; border-radius: 4px;">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 0.75rem; margin-bottom: 1rem; border-radius: 4px;">
                    {{ session('success') }}
                </div>
            @endif
            
            <form action="{{ route('register') }}" method="POST">
                @csrf
                
                <div style="margin-bottom: 1rem;">
                    <label for="nama" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Nama</label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        value="{{ old('nama') }}"
                        required 
                        autofocus
                        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
                        placeholder="Masukkan nama Anda"
                    >
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label for="register_email" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Email</label>
                    <input 
                        type="email" 
                        id="register_email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
                        placeholder="Masukkan email Anda"
                    >
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label for="register_password" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Password</label>
                    <input 
                        type="password" 
                        id="register_password" 
                        name="password" 
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
                        placeholder="Masukkan password Anda"
                    >
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="password_confirmation" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Konfirmasi Password</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
                        placeholder="Konfirmasi password Anda"
                    >
                </div>
                
                <button 
                    type="submit" 
                    style="width: 100%; padding: 0.75rem; background: #28a745; color: white; border: none; border-radius: 4px; font-size: 1rem; font-weight: 500; cursor: pointer; transition: background 0.3s;"
                    onmouseover="this.style.background='#218838'"
                    onmouseout="this.style.background='#28a745'"
                >
                    Register
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function showLogin() {
        document.getElementById('loginForm').style.display = 'block';
        document.getElementById('registerForm').style.display = 'none';
        document.getElementById('loginTab').style.borderBottomColor = '#007bff';
        document.getElementById('loginTab').style.color = '#007bff';
        document.getElementById('registerTab').style.borderBottomColor = 'transparent';
        document.getElementById('registerTab').style.color = '#666';
    }
    
    function showRegister() {
        document.getElementById('loginForm').style.display = 'none';
        document.getElementById('registerForm').style.display = 'block';
        document.getElementById('registerTab').style.borderBottomColor = '#28a745';
        document.getElementById('registerTab').style.color = '#28a745';
        document.getElementById('loginTab').style.borderBottomColor = 'transparent';
        document.getElementById('loginTab').style.color = '#666';
    }
    
    // Auto show register form if there are register errors or show_register flag
    @if(($errors->any() && session('register_errors')) || session('show_register'))
        showRegister();
    @endif
</script>
@endsection

