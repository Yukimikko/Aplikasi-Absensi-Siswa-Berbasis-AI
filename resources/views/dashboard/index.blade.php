@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div>
    <h1 style="margin-bottom: 2rem; color: #333;">Dashboard</h1>
    
    <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 1rem; color: #333;">Selamat Datang, {{ Auth::user()->nama }}!</h2>
        <p style="color: #666; margin-bottom: 2rem;">Ini adalah halaman dashboard. CRUD operations akan ditambahkan di sini.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border: 1px solid #dee2e6;">
                <h3 style="margin-bottom: 0.5rem; color: #333;">Data Siswa</h3>
                <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">Kelola data siswa</p>
                <a href="{{ route('siswa.index') }}" style="display: inline-block; background: #007bff; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; font-size: 0.9rem;">
                    Kelola Siswa →
                </a>
            </div>
            
            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border: 1px solid #dee2e6;">
                <h3 style="margin-bottom: 0.5rem; color: #333;">Data Absensi</h3>
                <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">Kelola data absensi siswa</p>
                <a href="{{ route('absensi.index') }}" style="display: inline-block; background: #28a745; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; font-size: 0.9rem;">
                    Kelola Absensi →
                </a>
            </div>
            
            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border: 1px solid #dee2e6;">
                <h3 style="margin-bottom: 0.5rem; color: #333;">Data User</h3>
                <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">Kelola data user/admin</p>
                <a href="{{ route('user.index') }}" style="display: inline-block; background: #dc3545; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; font-size: 0.9rem;">
                    Kelola User →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

