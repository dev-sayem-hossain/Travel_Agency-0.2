<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::withCount('tourPackages')
            ->orderBy('is_featured', 'desc')
            ->orderBy('name')
            ->get();

        return view('destinations.index', compact('destinations'));
    }

    public function show($slug)
    {
        $destination = Destination::where('slug', $slug)
            ->with(['tourPackages' => function($q) {
                $q->where('is_active', true);
            }])
            ->firstOrFail();

        return view('destinations.show', compact('destination'));
    }
}
