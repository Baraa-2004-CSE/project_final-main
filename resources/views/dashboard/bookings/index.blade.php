@extends('dashboard.layout.admin')

@section('content')
<div class="row pt-4">
    <div class="col-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header align-items-center d-flex justify-content-between">
                <h3 class="card-title flex-grow-1"><b>Bookings</b> Management</h3>
                <div class="d-flex" style="gap: 10px;">
                    {{-- زر Trash --}}
                    <a href="{{ route('admin.bookings.trash') }}" class="btn btn-warning btn-sm shadow-sm">
                        <i class="fas fa-trash-alt mr-1"></i> Trash
                    </a>
                    {{-- زر إضافة جديد --}}
                    <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary shadow-sm">
                        <i class="fas fa-plus-circle mr-1"></i> New Booking
                    </a>
                </div>
            </div>

            {{-- فلترز --}}
            <div class="card-body border-bottom bg-light">
                <form method="GET" action="{{ route('admin.bookings.index') }}" class="form-inline">
                    <div class="form-group mr-2">
                        <label class="mr-1">Status:</label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="">All</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group mr-2">
                        <label class="mr-1">Date:</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                    </div>
                    <div class="form-group mr-2">
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-secondary ml-1">Clear</a>
                </form>
            </div>

            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td class="align-middle font-weight-bold">#{{ $booking->id }}</td>
                            <td class="align-middle">
                                <div class="font-weight-bold">{{ $booking->patient_name }}</div>
                                <small>{{ $booking->patient_email }}<br>{{ $booking->patient_phone }}</small>
                            </td>
                            <td class="align-middle">
                                @if($booking->team)
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $booking->team->image ?? 'https://ui-avatars.com/api/?name=' . urlencode($booking->team->name) }}"
                                             class="img-circle elevation-2 mr-2" width="35" height="35">
                                        <div>
                                            <strong>{{ $booking->team->name }}</strong><br>
                                            <small>{{ $booking->team->position }}</small>
                                        </div>
                                    </div>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="align-middle">
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}<br>
                                <small>{{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}</small>
                            </td>
                            <td class="align-middle text-center">
                                @if($booking->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="badge badge-info">Confirmed</span>
                                @elseif($booking->status == 'completed')
                                    <span class="badge badge-success">Completed</span>
                                @else
                                    <span class="badge badge-danger">Cancelled</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-success" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.bookings.edit', $booking->id) }}" class="btn btn-sm btn-info" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center p-5">
                                    <i class="fas fa-calendar-times fa-3x text-muted mb-3 d-block"></i>
                                    <h5>No bookings found</h5>
                                    <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary mt-2">Create your first booking</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer clearfix">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
