@extends('crud.show')

@section('crud-title', 'Detail Data Siswa')
@section('edit-route', route('siswa.edit', $item->id))
@section('index-route', route('siswa.index'))

@section('detail-fields')
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">ID</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->id }}</div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">NIS</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->nis }}</div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Nama</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->nama }}</div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Kelas</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->kelas }}</div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Jenis Kelamin</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->jenis_kelamin ?? '-' }}</div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Alamat</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->alamat ?? '-' }}</div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">No. Telepon</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->no_telp ?? '-' }}</div>
    </div>
@endsection

