@extends('crud.edit')

@section('crud-title', 'Edit Data Siswa')
@section('update-route', route('siswa.update', $item->id))
@section('index-route', route('siswa.index'))

@section('form-fields')
    <div style="margin-bottom: 1rem;">
        <label for="nis" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">NIS <span style="color: red;">*</span></label>
        <input 
            type="text" 
            id="nis" 
            name="nis" 
            value="{{ old('nis', $item->nis) }}"
            required 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Masukkan NIS"
        >
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="nama" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Nama <span style="color: red;">*</span></label>
        <input 
            type="text" 
            id="nama" 
            name="nama" 
            value="{{ old('nama', $item->nama) }}"
            required 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Masukkan nama siswa"
        >
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="kelas" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Kelas <span style="color: red;">*</span></label>
        <input 
            type="text" 
            id="kelas" 
            name="kelas" 
            value="{{ old('kelas', $item->kelas) }}"
            required 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Contoh: X IPA 1"
        >
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="jenis_kelamin" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Jenis Kelamin</label>
        <select 
            id="jenis_kelamin" 
            name="jenis_kelamin" 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
        >
            <option value="">Pilih Jenis Kelamin</option>
            <option value="Laki-laki" {{ old('jenis_kelamin', $item->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ old('jenis_kelamin', $item->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="alamat" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Alamat</label>
        <textarea 
            id="alamat" 
            name="alamat" 
            rows="3"
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Masukkan alamat"
        >{{ old('alamat', $item->alamat) }}</textarea>
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="no_telp" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">No. Telepon</label>
        <input 
            type="text" 
            id="no_telp" 
            name="no_telp" 
            value="{{ old('no_telp', $item->no_telp) }}"
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Masukkan nomor telepon"
        >
    </div>
@endsection

