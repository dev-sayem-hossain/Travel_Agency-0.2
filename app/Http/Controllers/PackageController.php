<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = TourPackage::where('is_active', true)->with('destination');

        // Filter by destination
        if ($request->has('destination') && $request->destination) {
            $query->where('destination_id', $request->destination);
        }

        // Filter by price range
        if ($request->has('price_min') && $request->price_min) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->has('price_max') && $request->price_max) {
            $query->where('price', '<=', $request->price_max);
        }

        // Filter by duration
        if ($request->has('duration') && $request->duration) {
            $query->where('duration_days', '<=', $request->duration);
        }

        // Filter by difficulty
        if ($request->has('difficulty') && $request->difficulty) {
            $query->where('difficulty_level', $request->difficulty);
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'duration':
                $query->orderBy('duration_days', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $packages = $query->paginate(12);
        $destinations = Destination::all();

        return view('packages.index', compact('packages', 'destinations'));
    }

    public function show($slug)
    {
        $package = TourPackage::where('slug', $slug)
            ->where('is_active', true)
            ->with(['destination', 'itineraries', 'images', 'testimonials' => function($q) {
                $q->where('is_approved', true)->take(5);
            }])
            ->firstOrFail();

        $relatedPackages = TourPackage::where('destination_id', $package->destination_id)
            ->where('id', '!=', $package->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('packages.show', compact('package', 'relatedPackages'));
    }
}
