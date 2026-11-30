<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index()
    {
        $items = Vehicle::latest()->paginate(12);
        return view('admin.vehicles.index', compact('items'));
    }

    public function create()
    {
        return view('admin.vehicles.form', ['item'=>new Vehicle(), 'action'=>route('admin.vehicles.store'), 'method'=>'POST']);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_available'] = $request->boolean('is_available');
        if ($request->hasFile('photo')) $data['photo'] = $request->file('photo')->store('vehicles','public');
        Vehicle::create($data);
        return redirect()->route('admin.vehicles.index')->with('success','Kendaraan berhasil ditambahkan.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.form', ['item'=>$vehicle, 'action'=>route('admin.vehicles.update',$vehicle), 'method'=>'PUT']);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $this->validated($request);
        if ($request->hasFile('photo')) {
            if ($vehicle->photo) Storage::disk('public')->delete($vehicle->photo);
            $data['photo'] = $request->file('photo')->store('vehicles','public');
        }
        $data['is_active'] = $request->boolean('is_active');
        $data['is_available'] = $request->boolean('is_available');
        $vehicle->update($data);
        return redirect()->route('admin.vehicles.index')->with('success','Kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->photo) Storage::disk('public')->delete($vehicle->photo);
        $vehicle->delete();
        return back()->with('success','Kendaraan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'=>['required','string','max:150'],
            'brand'=>['nullable','string','max:100'],
            'type'=>['required','string','max:80'],
            'plate_number'=>['nullable','string','max:20'],
            'capacity'=>['required','integer','min:1','max:100'],
            'price_per_day'=>['required','numeric','min:0'],
            'transmission'=>['required','string','max:40'],
            'description'=>['nullable','string'],
            'photo'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'],
            'is_available'=>['nullable','boolean'],
            'is_active'=>['nullable','boolean'],
        ]);
    }
}
