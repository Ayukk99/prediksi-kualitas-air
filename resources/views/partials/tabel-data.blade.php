<table>
    <tr>
        <th>No</th>
        <th>pH</th>
        <th>Kekeruhan</th>
        <th>Suhu</th>
        <th>Status</th>
        <th>Waktu</th>
        <th>Aksi</th>
    </tr>

    @foreach($riwayat as $i => $r)
    <tr>
        <td>{{ $riwayat->firstItem() + $i }}</td>
        <td>{{ $r->ph }}</td>
        <td>{{ $r->kekeruhan }}</td>
        <td>{{ $r->suhu }}</td>
        <td class="{{ $r->status == 'Layak' ? 'status-layak':'status-tidak' }}">
            {{ $r->status }}
        </td>
        <td>{{ $r->created_at->format('d-m-Y H:i') }}</td>
        <td>
            <form method="POST" action="/hapus/{{ $r->id }}">
                @csrf @method('DELETE')
                <button>Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<!-- PAGINATION -->
<div style="margin-top:15px; text-align:center;">
@if ($riwayat->onFirstPage())
    <span style="padding:6px 12px; background:#eee;">◀</span>
@else
    <a href="{{ $riwayat->previousPageUrl() }}" style="padding:6px 12px; background:#1f4fd8; color:white;">◀</a>
@endif

<span style="margin:0 10px;">
    {{ $riwayat->currentPage() }} dari {{ $riwayat->lastPage() }}
</span>

@if ($riwayat->hasMorePages())
    <a href="{{ $riwayat->nextPageUrl() }}" style="padding:6px 12px; background:#1f4fd8; color:white;">▶</a>
@else
    <span style="padding:6px 12px; background:#eee;">▶</span>
@endif
</div>
