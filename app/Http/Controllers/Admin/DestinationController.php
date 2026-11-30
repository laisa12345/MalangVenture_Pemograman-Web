<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DestinationController extends Controller
{
    public function index()
    {
        $items = Destination::latest()->paginate(12);
        return view('admin.destinations.index', compact('items'));
    }

    public function create()
    {
        return view('admin.destinations.form', ['item'=>new Destination(), 'action'=>route('admin.destinations.store'), 'method'=>'POST']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>['required','string','max:150'],
            'city'=>['required','string','max:100'],
            'category'=>['required','string','max:80'],
            'address'=>['nullable','string','max:255'],
            'description'=>['required','string'],
            'photo'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'],
            'is_active'=>['nullable','boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('photo')) $data['photo'] = $request->file('photo')->store('destinations','public');
        Destination::create($data);
        return redirect()->route('admin.destinations.index')->with('success','Destinasi berhasil ditambahkan.');
    }

    public function edit(Destination $destination)
    {
        return view('admin.destinations.form', ['item'=>$destination, 'action'=>route('admin.destinations.update',$destination), 'method'=>'PUT']);
    }

    public function update(Request $request, Destination $destination)
    {
        $data = $request->validate([
            'name'=>['required','string','max:150'],
            'city'=>['required','string','max:100'],
            'category'=>['required','string','max:80'],
            'address'=>['nullable','string','max:255'],
            'description'=>['required','string'],
            'photo'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'],
            'is_active'=>['nullable','boolean'],
        ]);
        if ($request->hasFile('photo')) {
            if ($destination->photo) Storage::disk('public')->delete($destination->photo);
            $data['photo'] = $request->file('photo')->store('destinations','public');
        }
        $data['is_active'] = $request->boolean('is_active');
        $destination->update($data);
        return redirect()->route('admin.destinations.index')->with('success','Destinasi berhasil diperbarui.');
    }

    public function destroy(Destination $destination)
    {
        if ($destination->photo) Storage::disk('public')->delete($destination->photo);
        $destination->delete();
        return back()->with('success','Destinasi berhasil dihapus.');
    }
}
