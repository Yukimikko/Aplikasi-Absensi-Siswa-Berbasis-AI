@extends('crud.edit')

@section('crud-title', 'Edit Data User')
@section('update-route', route('user.update', $item->id))
@section('index-route', route('user.index'))

@section('form-fields')
    <div style="margin-bottom: 1rem;">
        <label for="nama" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Nama <span style="color: red;">*</span></label>
        <input 
            type="text" 
            id="nama" 
            name="nama" 
            value="{{ old('nama', $item->nama) }}"
            required 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Masukkan nama user"
        >
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="email" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Email <span style="color: red;">*</span></label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="{{ old('email', $item->email) }}"
            required 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Masukkan email"
        >
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="password" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Password Baru</label>
        <input 
            type="password" 
            id="password" 
            name="password" 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Kosongkan jika tidak ingin mengubah password"
        >
        <small style="color: #666; font-size: 0.875rem;">Kosongkan jika tidak ingin mengubah password</small>
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="password_confirmation" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Konfirmasi Password Baru</label>
        <input 
            type="password" 
            id="password_confirmation" 
            name="password_confirmation" 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Konfirmasi password baru"
        >
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="level" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Level <span style="color: red;">*</span></label>
        <select 
            id="level" 
            name="level" 
            required 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
        >
            <option value="user" {{ old('level', $item->level) == 'user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ old('level', $item->level) == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
    </div>
@endsection

