<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourPackageController extends Controller
{
    public function index()
    {
        $items = TourPackage::with('destinations')->latest()->paginate(12);
        return view('admin.packages.index', compact('items'));
    }

    public function create()
    {
        $destinations = Destination::orderBy('name')->get();
        return view('admin.packages.form', ['item'=>new TourPackage(), 'destinations'=>$destinations, 'action'=>route('admin.packages.store'), 'method'=>'POST']);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $destinationIds = $data['destination_ids'] ?? [];
        unset($data['destination_ids']);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('photo')) $data['photo'] = $request->file('photo')->store('packages','public');
        $package = TourPackage::create($data);
        $package->destinations()->sync($destinationIds);
        return redirect()->route('admin.packages.index')->with('success','Paket trip berhasil ditambahkan.');
    }

    public function edit(TourPackage $package)
    {
        $destinations = Destination::orderBy('name')->get();
        $package->load('destinations');
        return view('admin.packages.form', ['item'=>$package, 'destinations'=>$destinations, 'action'=>route('admin.packages.update',$package), 'method'=>'PUT']);
    }

    public function update(Request $request, TourPackage $package)
    {
        $data = $this->validated($request);
        $destinationIds = $data['destination_ids'] ?? [];
        unset($data['destination_ids']);
        if ($request->hasFile('photo')) {
            if ($package->photo) Storage::disk('public')->delete($package->photo);
            $data['photo'] = $request->file('photo')->store('packages','public');
        }
        $data['is_active'] = $request->boolean('is_active');
        $package->update($data);
        $package->destinations()->sync($destinationIds);
        return redirect()->route('admin.packages.index')->with('success','Paket trip berhasil diperbarui.');
    }

    public function destroy(TourPackage $package)
    {
        if ($package->photo) Storage::disk('public')->delete($package->photo);
        $package->delete();
        return back()->with('success','Paket trip berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'=>['required','string','max:150'],
            'description'=>['required','string'],
            'duration_days'=>['required','integer','min:1','max:60'],
            'price_per_person'=>['required','numeric','min:0'],
            'min_participants'=>['required','integer','min:1'],
            'max_participants'=>['required','integer','gte:min_participants','max:100'],
            'destination_ids'=>['nullable','array'],
            'destination_ids.*'=>['integer','exists:destinations,id'],
            'photo'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'],
            'is_active'=>['nullable','boolean'],
        ]);
    }
}
