@extends('dashboard.layout.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stats Card 1 -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Total Bookings</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Booking::count() }}</p>
            </div>
            <div class="bg-blue-100 rounded-full p-3">
                <i class="fas fa-calendar-check text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Stats Card 2 -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Team Members</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Team::count() }}</p>
            </div>
            <div class="bg-purple-100 rounded-full p-3">
                <i class="fas fa-user-md text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Stats Card 3 -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Testimonials</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Testimonial::count() }}</p>
            </div>
            <div class="bg-yellow-100 rounded-full p-3">
                <i class="fas fa-star text-yellow-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Stats Card 4 -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Pending Bookings</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Booking::where('status', 'pending')->count() }}</p>
            </div>
            <div class="bg-orange-100 rounded-full p-3">
                <i class="fas fa-hourglass-half text-orange-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings Table -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">Recent Bookings</h3>
        <a href="{{ route('bookings.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All →</a>
    </div>
    <div class="p-6">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse(\App\Models\Booking::with('team')->latest()->take(5)->get() as $booking)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $booking->patient_name }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $booking->team->full_name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $booking->booking_date->format('M d, Y') }} at {{ $booking->booking_time->format('H:i') }}
                    </td>
                    <td class="px-4 py-3 text-sm">
                        @if($booking->status == 'pending')
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                        @elseif($booking->status == 'confirmed')
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Confirmed</span>
                        @elseif($booking->status == 'completed')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Cancelled</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-gray-500">No bookings found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
    <a href="{{ route('bookings.create') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center">
            <div class="bg-blue-100 rounded-full p-3 mr-4">
                <i class="fas fa-plus-circle text-blue-600 text-xl"></i>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800">New Booking</h4>
                <p class="text-sm text-gray-500">Create appointment</p>
            </div>
        </div>
    </a>

    <a href="{{ route('team.create') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center">
            <div class="bg-purple-100 rounded-full p-3 mr-4">
                <i class="fas fa-user-plus text-purple-600 text-xl"></i>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800">Add Doctor</h4>
                <p class="text-sm text-gray-500">New team member</p>
            </div>
        </div>
    </a>

    <a href="{{ route('testimonials.create') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center">
            <div class="bg-yellow-100 rounded-full p-3 mr-4">
                <i class="fas fa-star text-yellow-600 text-xl"></i>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800">Add Testimonial</h4>
                <p class="text-sm text-gray-500">New review</p>
            </div>
        </div>
    </a>
</div>
@endsection
