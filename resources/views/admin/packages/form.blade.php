@extends('admin.layout')
@section('admin_title',$item->exists?'Edit Paket':'Tambah Paket')
@section('admin_content')
<div class="admin-panel narrow-panel"><form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="stack-form">@csrf @if($method==='PUT')@method('PUT')@endif
<label>Nama paket<input name="name" value="{{ old('name',$item->name) }}" required></label>
<label>Deskripsi<textarea name="description" rows="4" required>{{ old('description',$item->description) }}</textarea></label>
<div class="form-row"><label>Durasi (hari)<input type="number" name="duration_days" min="1" value="{{ old('duration_days',$item->duration_days ?? 1) }}" required></label><label>Harga per orang<input type="number" name="price_per_person" min="0" step="1000" value="{{ old('price_per_person',$item->price_per_person) }}" required></label></div>
<div class="form-row"><label>Minimal peserta<input type="number" name="min_participants" min="1" value="{{ old('min_participants',$item->min_participants ?? 1) }}" required></label><label>Maksimal peserta<input type="number" name="max_participants" min="1" value="{{ old('max_participants',$item->max_participants ?? 20) }}" required></label></div>
<label>Destinasi (Ctrl/Command untuk pilih beberapa)<select name="destination_ids[]" multiple size="5">@foreach($destinations as $destination)<option value="{{ $destination->id }}" @selected(collect(old('destination_ids',$item->destinations->pluck('id')->all() ?? []))->contains($destination->id))>{{ $destination->name }} — {{ $destination->city }}</option>@endforeach</select></label>
<label>Foto (JPG/PNG/WEBP, maks. 3 MB)<input type="file" name="photo" accept="image/*"></label>
<label class="check-line"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active ?? true))> Aktif ditampilkan</label>
<div class="form-actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-ghost" href="{{ route('admin.packages.index') }}">Batal</a></div>
</form></div>
@endsection
