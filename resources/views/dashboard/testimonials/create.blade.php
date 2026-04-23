@extends('dashboard.layout.admin')

@section('content')
<div class="row pt-4">
    <div class="col-md-10 offset-md-1">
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

        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-star mr-2"></i>Add New Testimonial</h3>
                <div class="card-tools">
                    <span class="badge badge-warning">Client Review</span>
                </div>
            </div>

            <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        {{-- Client Name --}}
                        <div class="col-md-6 form-group">
                            <label for="client_name">Client Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-warning text-white"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" name="client_name" id="client_name" class="form-control @error('client_name') is-invalid @enderror"
                                       value="{{ old('client_name') }}" placeholder="Enter client name" required>
                            </div>
                            @error('client_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Client Role --}}
                        <div class="col-md-6 form-group">
                            <label for="client_role">Client Role / Position <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-warning text-white"><i class="fas fa-briefcase"></i></span>
                                </div>
                                <select name="client_role" id="client_role" class="form-control @error('client_role') is-invalid @enderror" required>
                                    <option value="">-- Select Role --</option>
                                    <option value="Manager" {{ old('client_role') == 'Manager' ? 'selected' : '' }}>Manager</option>
                                    <option value="Doctor" {{ old('client_role') == 'Doctor' ? 'selected' : '' }}>Doctor</option>
                                    <option value="Engineer" {{ old('client_role') == 'Engineer' ? 'selected' : '' }}>Engineer</option>
                                    <option value="Lawyer" {{ old('client_role') == 'Lawyer' ? 'selected' : '' }}>Lawyer</option>
                                    <option value="Teacher" {{ old('client_role') == 'Teacher' ? 'selected' : '' }}>Teacher</option>
                                    <option value="Student" {{ old('client_role') == 'Student' ? 'selected' : '' }}>Student</option>
                                    <option value="Business Owner" {{ old('client_role') == 'Business Owner' ? 'selected' : '' }}>Business Owner</option>
                                    <option value="Employee" {{ old('client_role') == 'Employee' ? 'selected' : '' }}>Employee</option>
                                    <option value="Regular Customer" {{ old('client_role') == 'Regular Customer' ? 'selected' : '' }}>Regular Customer</option>
                                </select>
                            </div>
                            @error('client_role')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        {{-- Client Image (File Upload) --}}
                        <div class="col-md-12 form-group">
                            <label for="client_image">Client Image</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white"><i class="fas fa-image"></i></span>
                                </div>
                                <input type="file" name="client_image" id="client_image" class="form-control @error('client_image') is-invalid @enderror" accept="image/*" onchange="previewImage(event)">
                            </div>
                            <small class="text-muted">Allowed formats: JPG, JPEG, PNG. Max size: 2MB</small>
                            @error('client_image')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                            {{-- Image Preview --}}
                            <div id="imagePreviewContainer" class="mt-2" style="display: none;">
                                <small class="text-muted">Image preview:</small><br>
                                <img id="imagePreview" src="#" alt="Preview" style="max-width: 100px; max-height: 100px;" class="img-circle mt-1">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Content --}}
                        <div class="col-md-12 form-group">
                            <label for="content">Testimonial Content <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-warning text-white"><i class="fas fa-quote-left"></i></span>
                                </div>
                                <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror"
                                          rows="5" placeholder="Write the client's testimonial here..." required>{{ old('content') }}</textarea>
                            </div>
                            @error('content')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        {{-- Rating --}}
                        <div class="col-md-6 form-group">
                            <label for="rating">Rating <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-warning text-white"><i class="fas fa-star"></i></span>
                                </div>
                                <select name="rating" id="rating" class="form-control @error('rating') is-invalid @enderror" required>
                                    <option value="5" {{ old('rating', 5) == 5 ? 'selected' : '' }}>★★★★★ (5/5) - Excellent</option>
                                    <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>★★★★☆ (4/5) - Very Good</option>
                                    <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>★★★☆☆ (3/5) - Good</option>
                                    <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>★★☆☆☆ (2/5) - Fair</option>
                                    <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>★☆☆☆☆ (1/5) - Poor</option>
                                </select>
                            </div>
                            @error('rating')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Status (Checkbox) --}}
                        <div class="col-md-6 form-group">
                            <div class="custom-control custom-checkbox mt-4 pt-2">
                                <input type="checkbox" name="is_active" value="1" id="is_active" class="custom-control-input" {{ old('is_active') ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">
                                    <i class="fas fa-check-circle text-success mr-1"></i> Active (Show on website)
                                </label>
                            </div>
                            <small class="text-muted">If unchecked, this testimonial will be hidden from the website</small>
                            @error('is_active')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-right">
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-default">
                        <i class="fas fa-times mr-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-warning px-4">
                        <i class="fas fa-save mr-1"></i> Save Testimonial
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JavaScript for Image Preview --}}
@push('scripts')
<script>
    function previewImage(event) {
        const reader = new FileReader();
        const imagePreview = document.getElementById('imagePreview');
        const container = document.getElementById('imagePreviewContainer');

        reader.onload = function() {
            if (reader.readyState === 2) {
                imagePreview.src = reader.result;
                container.style.display = 'block';
            }
        }

        if (event.target.files && event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        } else {
            container.style.display = 'none';
            imagePreview.src = '#';
        }
    }
</script>
@endpush
@endsection
