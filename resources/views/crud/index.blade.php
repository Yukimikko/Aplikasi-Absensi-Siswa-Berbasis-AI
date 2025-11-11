@extends('layouts.dashboard')

@section('title', 'CRUD Management')

@section('content')
<div>
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('dashboard') }}" style="display: inline-flex; align-items: center; color: #007bff; text-decoration: none; margin-bottom: 1rem;">
            <span style="margin-right: 0.5rem;">←</span> Kembali ke Dashboard
        </a>
    </div>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: #333;">@yield('crud-title', 'Data Management')</h1>
        <a href="@yield('create-route')" style="background: #28a745; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 4px; font-weight: 500;">
            + Tambah Data
        </a>
    </div>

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

    <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    @yield('table-headers')
                    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        @includeFirst([
                            'crud.' . ($routeName ?? 'crud') . '.table-row',
                            'crud.table-row-default'
                        ], ['item' => $item])
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                @php
                                    $routeName = $routeName ?? 'crud';
                                @endphp
                                <a href="{{ route($routeName . '.show', $item->id) }}" style="color: #007bff; text-decoration: none; padding: 0.25rem 0.5rem; border: 1px solid #007bff; border-radius: 4px; font-size: 0.875rem;">
                                    Lihat
                                </a>
                                <a href="{{ route($routeName . '.edit', $item->id) }}" style="color: #ffc107; text-decoration: none; padding: 0.25rem 0.5rem; border: 1px solid #ffc107; border-radius: 4px; font-size: 0.875rem;">
                                    Edit
                                </a>
                                <form action="{{ route($routeName . '.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #dc3545; color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer; font-size: 0.875rem;">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="100%" style="padding: 2rem; text-align: center; color: #666;">
                            Tidak ada data
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

