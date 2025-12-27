<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(Request $request, $packageId)
    {
        $package = TourPackage::where('id', $packageId)
            ->where('is_active', true)
            ->with('destination')
            ->firstOrFail();

        return view('bookings.create', compact('package'));
    }

    public function store(StoreBookingRequest $request)
    {
        $package = TourPackage::findOrFail($request->tour_package_id);
        
        $totalAmount = $package->price * $request->number_of_travelers;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'tour_package_id' => $request->tour_package_id,
            'travel_date' => $request->travel_date,
            'number_of_travelers' => $request->number_of_travelers,
            'total_amount' => $totalAmount,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'special_requests' => $request->special_requests,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.show', $booking->id)
            ->with('success', 'Booking created successfully! Your booking number is: ' . $booking->booking_number);
    }

    public function show($id)
    {
        $booking = Booking::with(['tourPackage.destination', 'payment'])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('bookings.show', compact('booking'));
    }

    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['tourPackage.destination'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }
}
