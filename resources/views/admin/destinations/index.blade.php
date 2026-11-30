@extends('admin.layout')
@section('admin_title','Kelola Destinasi')
@section('admin_content')
<div class="admin-panel"><div class="panel-head"><div><h2>Data Destinasi Wisata</h2><p>Tambah, ubah, dan hapus destinasi.</p></div><a class="btn btn-primary" href="{{ route('admin.destinations.create') }}">+ Tambah Destinasi</a></div>
<div class="table-wrap"><table><thead><tr><th>Nama</th><th>Kota</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item->name }}</td><td>{{ $item->city }}</td><td>{{ $item->category }}</td><td>{{ $item->is_active?'Aktif':'Nonaktif' }}</td><td class="actions"><a class="btn btn-small" href="{{ route('admin.destinations.edit',$item) }}">Edit</a><form method="POST" action="{{ route('admin.destinations.destroy',$item) }}" onsubmit="return confirm('Hapus destinasi ini?')">@csrf @method('DELETE')<button class="btn btn-small btn-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="5" class="empty-state">Belum ada data.</td></tr>@endforelse
</tbody></table></div>{{ $items->links() }}</div>
@endsection
