@extends('crud.show')

@section('crud-title', 'Detail Data User')
@section('edit-route', route('user.edit', $item->id))
@section('index-route', route('user.index'))

@section('detail-fields')
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">ID</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->id }}</div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Nama</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->nama }}</div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Email</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->email }}</div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Level</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">
            @if($item->level == 'admin')
                <span style="background: #dc3545; color: white; padding: 0.25rem 0.5rem; border-radius: 4px;">Admin</span>
            @else
                <span style="background: #6c757d; color: white; padding: 0.25rem 0.5rem; border-radius: 4px;">User</span>
            @endif
        </div>
    </div>
@endsection

