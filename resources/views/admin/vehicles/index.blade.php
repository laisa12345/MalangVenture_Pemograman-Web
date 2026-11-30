@extends('admin.layout')
@section('admin_title','Kelola Kendaraan')
@section('admin_content')
<div class="admin-panel"><div class="panel-head"><div><h2>Armada Kendaraan</h2><p>Kelola unit rental dan tarif harian.</p></div><a class="btn btn-primary" href="{{ route('admin.vehicles.create') }}">+ Tambah Kendaraan</a></div>
<div class="table-wrap"><table><thead><tr><th>Kendaraan</th><th>Tipe</th><th>Kapasitas</th><th>Tarif/hari</th><th>Ketersediaan</th><th>Aksi</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item->name }}<small>{{ $item->plate_number }}</small></td><td>{{ $item->type }}</td><td>{{ $item->capacity }} orang</td><td>Rp {{ number_format($item->price_per_day,0,',','.') }}</td><td>{{ $item->is_available?'Tersedia':'Tidak tersedia' }}</td><td class="actions"><a class="btn btn-small" href="{{ route('admin.vehicles.edit',$item) }}">Edit</a><form method="POST" action="{{ route('admin.vehicles.destroy',$item) }}" onsubmit="return confirm('Hapus kendaraan ini?')">@csrf @method('DELETE')<button class="btn btn-small btn-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="6" class="empty-state">Belum ada kendaraan.</td></tr>@endforelse
</tbody></table></div>{{ $items->links() }}</div>
@endsection
