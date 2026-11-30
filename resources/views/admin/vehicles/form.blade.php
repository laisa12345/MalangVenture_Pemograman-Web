@extends('admin.layout')
@section('admin_title',$item->exists?'Edit Kendaraan':'Tambah Kendaraan')
@section('admin_content')
<div class="admin-panel narrow-panel"><form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="stack-form">@csrf @if($method==='PUT')@method('PUT')@endif
<label>Nama kendaraan<input name="name" value="{{ old('name',$item->name) }}" required></label>
<div class="form-row"><label>Brand<input name="brand" value="{{ old('brand',$item->brand) }}"></label><label>Tipe<input name="type" value="{{ old('type',$item->type) }}" required></label></div>
<div class="form-row"><label>Nomor polisi<input name="plate_number" value="{{ old('plate_number',$item->plate_number) }}"></label><label>Kapasitas<input type="number" name="capacity" min="1" value="{{ old('capacity',$item->capacity ?? 4) }}" required></label></div>
<div class="form-row"><label>Tarif per hari<input type="number" name="price_per_day" min="0" step="1000" value="{{ old('price_per_day',$item->price_per_day) }}" required></label><label>Transmisi<input name="transmission" value="{{ old('transmission',$item->transmission ?? 'Manual') }}" required></label></div>
<label>Deskripsi<textarea name="description" rows="4">{{ old('description',$item->description) }}</textarea></label>
<label>Foto (JPG/PNG/WEBP, maks. 3 MB)<input type="file" name="photo" accept="image/*"></label>
<label class="check-line"><input type="checkbox" name="is_available" value="1" @checked(old('is_available',$item->is_available ?? true))> Tersedia untuk disewa</label>
<label class="check-line"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active ?? true))> Aktif ditampilkan</label>
<div class="form-actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-ghost" href="{{ route('admin.vehicles.index') }}">Batal</a></div>
</form></div>
@endsection
