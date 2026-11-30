@extends('admin.layout')
@section('admin_title',$item->exists?'Edit Destinasi':'Tambah Destinasi')
@section('admin_content')
<div class="admin-panel narrow-panel"><form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="stack-form">@csrf @if($method==='PUT')@method('PUT')@endif
<label>Nama destinasi<input name="name" value="{{ old('name',$item->name) }}" required></label>
<label>Kota<input name="city" value="{{ old('city',$item->city) }}" required></label>
<label>Kategori<input name="category" value="{{ old('category',$item->category) }}" required placeholder="Alam, Pantai, Keluarga..."></label>
<label>Alamat<input name="address" value="{{ old('address',$item->address) }}"></label>
<label>Deskripsi<textarea name="description" rows="5" required>{{ old('description',$item->description) }}</textarea></label>
<label>Foto (JPG/PNG/WEBP, maks. 3 MB)<input type="file" name="photo" accept="image/*"></label>
<label class="check-line"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active ?? true))> Aktif ditampilkan</label>
<div class="form-actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-ghost" href="{{ route('admin.destinations.index') }}">Batal</a></div>
</form></div>
@endsection
