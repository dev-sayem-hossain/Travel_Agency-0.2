<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Destination;
use App\Models\Testimonial;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPackages = TourPackage::where('is_featured', true)
            ->where('is_active', true)
            ->with('destination')
            ->take(6)
            ->get();

        $featuredDestinations = Destination::where('is_featured', true)
            ->take(6)
            ->get();

        $testimonials = Testimonial::where('is_approved', true)
            ->where('is_featured', true)
            ->with('tourPackage')
            ->take(6)
            ->get();

        $recentBlogs = Blog::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('home', compact('featuredPackages', 'featuredDestinations', 'testimonials', 'recentBlogs'));
    }

    public function about()
    {
        return view('about');
    }

    public function faq()
    {
        return view('faq');
    }
}
