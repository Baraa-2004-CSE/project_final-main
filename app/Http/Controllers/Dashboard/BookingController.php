<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Team;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('doctor')->latest()->paginate(15);
        return view('dashboard.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $doctors = Team::where('is_active', true)->get();
        return view('dashboard.bookings.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'patient_email' => 'required|email|max:255',
            'patient_phone' => 'required|string|max:20',
            'doctor_id' => 'required|exists:teams,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'notes' => 'nullable|string'
        ]);

        // التحقق من وجود حجز مكرر لنفس الدكتور في نفس التاريخ والوقت
        $existingBooking = Booking::where('doctor_id', $request->doctor_id)
            ->where('booking_date', $request->booking_date)
            ->where('booking_time', $request->booking_time)
            ->exists();

        if ($existingBooking) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'This doctor is already booked at this date and time. Please choose another time.');
        }

        $validated['status'] = 'pending';
        Booking::create($validated);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking created successfully.');
    }

    public function show(Booking $booking)
    {
        return view('dashboard.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $doctors = Team::where('is_active', true)->get();
        return view('dashboard.bookings.edit', compact('booking', 'doctors'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'patient_email' => 'required|email|max:255',
            'patient_phone' => 'required|string|max:20',
            'doctor_id' => 'required|exists:teams,id',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string'
        ]);

        // التحقق من وجود حجز مكرر (باستثناء الحجز الحالي)
        $existingBooking = Booking::where('doctor_id', $request->doctor_id)
            ->where('booking_date', $request->booking_date)
            ->where('booking_time', $request->booking_time)
            ->where('id', '!=', $booking->id)
            ->exists();

        if ($existingBooking) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'This doctor is already booked at this date and time. Please choose another time.');
        }

        $booking->update($validated);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }

    public function restore($id)
    {
        Booking::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Booking restored');
    }

    // عرض سلة المحذوفات
    public function trash()
    {
        $bookings = Booking::onlyTrashed()->paginate(10);
        return view('dashboard.bookings.trash', compact('bookings'));
    }

    // استعادة كل الحجوزات
    public function restoreAll()
    {
        Booking::onlyTrashed()->restore();
        return redirect()->back()->with('success', 'All bookings restored successfully.');
    }

    // حذف نهائي لحجز واحد
    public function forceDelete($id)
    {
        Booking::withTrashed()->findOrFail($id)->forceDelete();
        return redirect()->back()->with('success', 'Booking permanently deleted.');
    }

    // حذف نهائي لكل الحجوزات في السلة
    public function forceDeleteAll()
    {
        Booking::onlyTrashed()->forceDelete();
        return redirect()->back()->with('success', 'Trash cleared successfully.');
    }
}
