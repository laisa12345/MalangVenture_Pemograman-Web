<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::where('is_active', true);
        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($q) use ($term) {
                $q->where('name','like',"%{$term}%")
                  ->orWhere('city','like',"%{$term}%")
                  ->orWhere('description','like',"%{$term}%");
            });
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $destinations = $query->latest()->get();
        $categories = Destination::where('is_active',true)->select('category')->distinct()->orderBy('category')->pluck('category');
        $packages = TourPackage::where('is_active',true)->with('destinations')->latest()->get();
        $vehicles = Vehicle::where('is_active',true)->where('is_available',true)->latest()->get();

        return view('home', compact('destinations','packages','vehicles','categories'));
    }

    public function destination(Destination $destination)
    {
        abort_unless($destination->is_active, 404);
        return view('details.destination', compact('destination'));
    }

    public function package(TourPackage $tourPackage)
    {
        abort_unless($tourPackage->is_active, 404);
        $tourPackage->load('destinations');
        return view('details.package', compact('tourPackage'));
    }

    public function vehicle(Vehicle $vehicle)
    {
        abort_unless($vehicle->is_active && $vehicle->is_available, 404);
        return view('details.vehicle', compact('vehicle'));
    }
}
