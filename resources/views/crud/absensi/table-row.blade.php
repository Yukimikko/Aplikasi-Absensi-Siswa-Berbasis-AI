<td style="padding: 1rem;">{{ $item->id }}</td>
<td style="padding: 1rem;">{{ $item->nis }}</td>
<td style="padding: 1rem;">{{ $item->siswa_nama }}</td>
<td style="padding: 1rem;">{{ $item->kelas }}</td>
<td style="padding: 1rem;">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
<td style="padding: 1rem;">
    @if($item->status == 'hadir')
        <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.875rem;">Hadir</span>
    @elseif($item->status == 'izin')
        <span style="background: #ffc107; color: #333; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.875rem;">Izin</span>
    @elseif($item->status == 'sakit')
        <span style="background: #fd7e14; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.875rem;">Sakit</span>
    @else
        <span style="background: #dc3545; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.875rem;">Tidak Hadir</span>
    @endif
</td>
<td style="padding: 1rem;">{{ $item->keterangan ?? '-' }}</td>

