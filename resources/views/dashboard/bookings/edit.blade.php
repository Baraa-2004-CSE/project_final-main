{{-- resources/views/dashboard/bookings/edit.blade.php --}}
@extends('dashboard.layout.admin')

@section('content')
<div class="row pt-4">
    <div class="col-md-10 offset-md-1">
        @if(session('error'))
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        <h5><i class="icon fas fa-ban"></i> Error!</h5>
        {{ session('error') }}
    </div>
@endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-ban"></i> Error!</h5>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card card-info card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit mr-2"></i>Edit Booking #{{ $booking->id }}</h3>
                <div class="card-tools">
                    <span class="badge badge-warning">Update Appointment</span>
                </div>
            </div>

            <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        {{-- Patient Name --}}
                        <div class="col-md-6 form-group">
                            <label for="patient_name">Patient Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" name="patient_name" id="patient_name" class="form-control @error('patient_name') is-invalid @enderror"
                                       value="{{ old('patient_name', $booking->patient_name) }}" required>
                            </div>
                            @error('patient_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Patient Email --}}
                        <div class="col-md-6 form-group">
                            <label for="patient_email">Patient Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i class="fas fa-envelope"></i></span>
                                </div>
                                <input type="email" name="patient_email" id="patient_email" class="form-control @error('patient_email') is-invalid @enderror"
                                       value="{{ old('patient_email', $booking->patient_email) }}" required>
                            </div>
                            @error('patient_email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        {{-- Patient Phone --}}
                        <div class="col-md-6 form-group">
                            <label for="patient_phone">Patient Phone <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i class="fas fa-phone"></i></span>
                                </div>
                                <input type="tel" name="patient_phone" id="patient_phone" class="form-control @error('patient_phone') is-invalid @enderror"
                                       placeholder="0591234567" value="{{ old('patient_phone', $booking->patient_phone) }}" required>
                            </div>
                            <small class="text-muted">مثال: 0591234567</small>
                            @error('patient_phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Select Doctor --}}
                        <div class="col-md-6 form-group">
                            <label for="doctor_id">Select Doctor <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i class="fas fa-user-md"></i></span>
                                </div>
                                <select name="doctor_id" id="doctor_id" class="form-control @error('doctor_id') is-invalid @enderror" required>
                                    <option value="">-- Choose a doctor --</option>
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}" {{ old('doctor_id', $booking->doctor_id) == $doctor->id ? 'selected' : '' }}>
                                            {{ $doctor->name }} - {{ $doctor->position }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('doctor_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        {{-- Booking Date --}}
                        <div class="col-md-6 form-group">
                            <label for="booking_date">Booking Date <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i class="fas fa-calendar-alt"></i></span>
                                </div>
                                <input type="date" name="booking_date" id="booking_date" class="form-control @error('booking_date') is-invalid @enderror"
                                       value="{{ old('booking_date', \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d')) }}" required>
                            </div>
                            @error('booking_date')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Booking Time --}}
                        <div class="col-md-6 form-group">
                            <label for="booking_time">Booking Time <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i class="fas fa-clock"></i></span>
                                </div>
                                <input type="time" name="booking_time" id="booking_time" class="form-control @error('booking_time') is-invalid @enderror"
                                       value="{{ old('booking_time', \Carbon\Carbon::parse($booking->booking_time)->format('H:i')) }}" required>
                            </div>
                            @error('booking_time')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        {{-- Status --}}
                        <div class="col-md-12 form-group">
                            <label for="status">Booking Status <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-warning text-white"><i class="fas fa-tag"></i></span>
                                </div>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="completed" {{ old('status', $booking->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="notes">Notes <span class="text-muted">(Optional)</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white"><i class="fas fa-sticky-note"></i></span>
                                </div>
                                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror"
                                          rows="3" placeholder="Any additional information about this appointment...">{{ old('notes', $booking->notes) }}</textarea>
                            </div>
                            @error('notes')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-right">
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-default">
                        <i class="fas fa-times mr-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-info px-4">
                        <i class="fas fa-save mr-1"></i> Update Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
