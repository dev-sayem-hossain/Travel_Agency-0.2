<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTourPackageRequest;
use App\Http\Requests\UpdateTourPackageRequest;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\PackageImage;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourPackageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isAdmin()) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index()
    {
        $packages = TourPackage::with('destination')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $destinations = Destination::all();
        return view('admin.packages.create', compact('destinations'));
    }

    public function store(StoreTourPackageRequest $request)
    {
        $data = $request->validated();
        
        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('packages', 'public');
        }

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        $package = TourPackage::create($data);

        // Handle itineraries
        if ($request->has('itineraries')) {
            foreach ($request->itineraries as $itinerary) {
                if (!empty($itinerary['title'])) {
                    Itinerary::create([
                        'tour_package_id' => $package->id,
                        'day_number' => $itinerary['day_number'],
                        'title' => $itinerary['title'],
                        'description' => $itinerary['description'] ?? '',
                        'activities' => $itinerary['activities'] ?? null,
                        'accommodation' => $itinerary['accommodation'] ?? null,
                        'meals' => $itinerary['meals'] ?? null,
                    ]);
                }
            }
        }

        // Handle additional images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                PackageImage::create([
                    'tour_package_id' => $package->id,
                    'image_path' => $image->store('packages', 'public'),
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.packages.index')
            ->with('success', 'Tour package created successfully!');
    }

    public function show(TourPackage $package)
    {
        $package->load(['destination', 'itineraries', 'images', 'bookings']);
        return view('admin.packages.show', compact('package'));
    }

    public function edit(TourPackage $package)
    {
        $destinations = Destination::all();
        $package->load(['itineraries', 'images']);
        return view('admin.packages.edit', compact('package', 'destinations'));
    }

    public function update(UpdateTourPackageRequest $request, TourPackage $package)
    {
        $data = $request->validated();

        if ($request->hasFile('main_image')) {
            if ($package->main_image) {
                Storage::disk('public')->delete($package->main_image);
            }
            $data['main_image'] = $request->file('main_image')->store('packages', 'public');
        }

        if ($request->has('title') && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        $package->update($data);

        // Update itineraries
        if ($request->has('itineraries')) {
            $package->itineraries()->delete();
            foreach ($request->itineraries as $itinerary) {
                if (!empty($itinerary['title'])) {
                    Itinerary::create([
                        'tour_package_id' => $package->id,
                        'day_number' => $itinerary['day_number'],
                        'title' => $itinerary['title'],
                        'description' => $itinerary['description'] ?? '',
                        'activities' => $itinerary['activities'] ?? null,
                        'accommodation' => $itinerary['accommodation'] ?? null,
                        'meals' => $itinerary['meals'] ?? null,
                    ]);
                }
            }
        }

        // Handle additional images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                PackageImage::create([
                    'tour_package_id' => $package->id,
                    'image_path' => $image->store('packages', 'public'),
                    'order' => $package->images()->max('order') + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.packages.index')
            ->with('success', 'Tour package updated successfully!');
    }

    public function destroy(TourPackage $package)
    {
        if ($package->main_image) {
            Storage::disk('public')->delete($package->main_image);
        }

        foreach ($package->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Tour package deleted successfully!');
    }
}
