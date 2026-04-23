@extends('dashboard.layout.admin')

@section('title', 'Booking Details')
@section('page-title', 'Booking Details #' . $booking->id)

@section('content')
<div class="row pt-4">
    <div class="col-md-10 offset-md-1">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-calendar-check mr-2"></i>Booking Information</h3>
                <div class="card-tools">
                    @if($booking->status == 'pending')
                        <span class="badge badge-warning">Pending</span>
                    @elseif($booking->status == 'confirmed')
                        <span class="badge badge-info">Confirmed</span>
                    @elseif($booking->status == 'completed')
                        <span class="badge badge-success">Completed</span>
                    @else
                        <span class="badge badge-danger">Cancelled</span>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    {{-- Patient Information --}}
                    <div class="col-md-6">
                        <div class="card card-outline card-primary">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-user mr-2"></i>Patient Information</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="35%">Full Name:</th>
                                        <td>{{ $booking->patient_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email Address:</th>
                                        <td>{{ $booking->patient_email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone Number:</th>
                                        <td>{{ $booking->patient_phone }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Appointment Information --}}
                    <div class="col-md-6">
                        <div class="card card-outline card-info">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-calendar-alt mr-2"></i>Appointment Information</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="35%">Doctor:</th>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($booking->doctor)
                                                    <img src="{{ $booking->doctor->image ?? 'https://ui-avatars.com/api/?name=' . urlencode($booking->doctor->name ?? 'Doctor') }}"
                                                         class="img-circle elevation-2 mr-2" width="35" height="35" style="object-fit: cover;">
                                                    <div>
                                                        <strong>{{ $booking->doctor->name ?? 'N/A' }}</strong><br>
                                                        <small>{{ $booking->doctor->position ?? '' }}</small>
                                                    </div>
                                                @else
                                                    N/A
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Date:</th>
                                        <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('F d, Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Time:</th>
                                        <td>{{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At:</th>
                                        <td>{{ $booking->created_at->format('M d, Y h:i A') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Notes --}}
                @if($booking->notes)
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-sticky-note mr-2"></i>Notes</h5>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">{{ $booking->notes }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Actions --}}
                <div class="row mt-4">
                    <div class="col-md-12 text-right">
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-default">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Bookings
                        </a>
                        <a href="{{ route('admin.bookings.edit', $booking->id) }}" class="btn btn-info">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                        <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash mr-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
