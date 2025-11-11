<td style="padding: 1rem;">{{ $item->id }}</td>
<td style="padding: 1rem;">{{ $item->nama }}</td>
<td style="padding: 1rem;">{{ $item->email }}</td>
<td style="padding: 1rem;">
    @if($item->level == 'admin')
        <span style="background: #dc3545; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.875rem;">Admin</span>
    @else
        <span style="background: #6c757d; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.875rem;">User</span>
    @endif
</td>

