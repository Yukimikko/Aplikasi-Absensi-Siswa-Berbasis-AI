@extends('layouts.dashboard')

@section('title', 'Edit Data')

@section('content')
<div>
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('dashboard') }}" style="display: inline-flex; align-items: center; color: #007bff; text-decoration: none; margin-bottom: 1rem;">
            <span style="margin-right: 0.5rem;">←</span> Kembali ke Dashboard
        </a>
    </div>
    
    <h1 style="margin-bottom: 2rem; color: #333;">@yield('crud-title', 'Edit Data')</h1>

    @if($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 1rem; margin-bottom: 1rem; border-radius: 4px;">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <form action="@yield('update-route')" method="POST">
            @csrf
            @method('PUT')
            
            @yield('form-fields')
            
            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" style="background: #007bff; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; font-weight: 500;">
                    Update
                </button>
                <a href="@yield('index-route')" style="background: #6c757d; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 4px; display: inline-block;">
                    Batal
                </a>
                <a href="{{ route('dashboard') }}" style="background: #17a2b8; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 4px; display: inline-block;">
                    Dashboard
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

