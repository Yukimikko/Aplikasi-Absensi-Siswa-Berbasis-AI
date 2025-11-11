@extends('layouts.dashboard')

@section('title', 'Detail Data')

@section('content')
<div>
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('dashboard') }}" style="display: inline-flex; align-items: center; color: #007bff; text-decoration: none; margin-bottom: 1rem;">
            <span style="margin-right: 0.5rem;">←</span> Kembali ke Dashboard
        </a>
    </div>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: #333;">@yield('crud-title', 'Detail Data')</h1>
        <div style="display: flex; gap: 0.5rem;">
            <a href="@yield('edit-route')" style="background: #ffc107; color: #333; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 4px; font-weight: 500;">
                Edit
            </a>
            <a href="@yield('index-route')" style="background: #6c757d; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 4px; font-weight: 500;">
                Kembali
            </a>
        </div>
    </div>

    <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        @yield('detail-fields')
    </div>
</div>
@endsection

