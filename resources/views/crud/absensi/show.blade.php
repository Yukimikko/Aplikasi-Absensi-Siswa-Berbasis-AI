@extends('crud.show')

@section('crud-title', 'Detail Data Absensi')
@section('edit-route', route('absensi.edit', $item->id))
@section('index-route', route('absensi.index'))

@section('detail-fields')
    @php
        $siswa = \Illuminate\Support\Facades\DB::table('siswa')->where('id', $item->siswa_id)->first();
    @endphp
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">ID</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->id }}</div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Siswa</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">
            {{ $siswa->nis ?? '-' }} - {{ $siswa->nama ?? '-' }} ({{ $siswa->kelas ?? '-' }})
        </div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Tanggal</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">
            {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
        </div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Status</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">
            @if($item->status == 'hadir')
                <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 4px;">Hadir</span>
            @elseif($item->status == 'izin')
                <span style="background: #ffc107; color: #333; padding: 0.25rem 0.5rem; border-radius: 4px;">Izin</span>
            @elseif($item->status == 'sakit')
                <span style="background: #fd7e14; color: white; padding: 0.25rem 0.5rem; border-radius: 4px;">Sakit</span>
            @else
                <span style="background: #dc3545; color: white; padding: 0.25rem 0.5rem; border-radius: 4px;">Tidak Hadir</span>
            @endif
        </div>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <label style="display: block; margin-bottom: 0.5rem; color: #666; font-weight: 500;">Keterangan</label>
        <div style="padding: 0.75rem; background: #f8f9fa; border-radius: 4px; color: #333;">{{ $item->keterangan ?? '-' }}</div>
    </div>
@endsection

