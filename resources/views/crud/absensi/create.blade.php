@extends('crud.create')

@section('crud-title', 'Tambah Data Absensi')
@section('store-route', route('absensi.store'))
@section('index-route', route('absensi.index'))

@section('form-fields')
    <div style="margin-bottom: 1rem;">
        <label for="siswa_id" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Siswa <span style="color: red;">*</span></label>
        <select 
            id="siswa_id" 
            name="siswa_id" 
            required 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
        >
            <option value="">Pilih Siswa</option>
            @foreach($siswaList as $siswa)
                <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                    {{ $siswa->nis }} - {{ $siswa->nama }} ({{ $siswa->kelas }})
                </option>
            @endforeach
        </select>
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="tanggal" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Tanggal <span style="color: red;">*</span></label>
        <input 
            type="date" 
            id="tanggal" 
            name="tanggal" 
            value="{{ old('tanggal', date('Y-m-d')) }}"
            required 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
        >
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="status" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Status <span style="color: red;">*</span></label>
        <select 
            id="status" 
            name="status" 
            required 
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
        >
            <option value="hadir" {{ old('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
            <option value="tidak_hadir" {{ old('status') == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
            <option value="izin" {{ old('status') == 'izin' ? 'selected' : '' }}>Izin</option>
            <option value="sakit" {{ old('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
        </select>
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="keterangan" style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Keterangan</label>
        <textarea 
            id="keterangan" 
            name="keterangan" 
            rows="3"
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Masukkan keterangan (opsional)"
        >{{ old('keterangan') }}</textarea>
    </div>
@endsection

