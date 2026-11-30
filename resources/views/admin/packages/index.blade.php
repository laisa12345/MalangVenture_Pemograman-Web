@extends('admin.layout')
@section('admin_title','Kelola Paket Trip')
@section('admin_content')
<div class="admin-panel"><div class="panel-head"><div><h2>Data Paket Perjalanan</h2><p>Kelola harga, durasi, dan destinasi paket.</p></div><a class="btn btn-primary" href="{{ route('admin.packages.create') }}">+ Tambah Paket</a></div>
<div class="table-wrap"><table><thead><tr><th>Nama Paket</th><th>Durasi</th><th>Harga/orang</th><th>Destinasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item->name }}</td><td>{{ $item->duration_days }} hari</td><td>Rp {{ number_format($item->price_per_person,0,',','.') }}</td><td>{{ $item->destinations->count() }}</td><td>{{ $item->is_active?'Aktif':'Nonaktif' }}</td><td class="actions"><a class="btn btn-small" href="{{ route('admin.packages.edit',$item) }}">Edit</a><form method="POST" action="{{ route('admin.packages.destroy',$item) }}" onsubmit="return confirm('Hapus paket ini?')">@csrf @method('DELETE')<button class="btn btn-small btn-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="6" class="empty-state">Belum ada data.</td></tr>@endforelse
</tbody></table></div>{{ $items->links() }}</div>
@endsection
