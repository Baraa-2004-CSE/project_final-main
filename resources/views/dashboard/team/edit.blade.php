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

        <div class="card card-info card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit mr-2"></i>Edit Team Member: {{ $team->name }}</h3>
                <div class="card-tools">
                    @if($team->is_active)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Inactive</span>
                    @endif
                </div>
            </div>

            <form action="{{ route('admin.team.update', $team->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    {{-- Row 1: Name and Position --}}
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="name">Full Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $team->name) }}" required>
                            </div>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="position">Position / Specialization <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i class="fas fa-stethoscope"></i></span>
                                </div>
                                <input type="text" name="position" id="position" class="form-control @error('position') is-invalid @enderror"
                                       value="{{ old('position', $team->position) }}" required>
                            </div>
                            @error('position')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 2: Profile Image (File Upload) --}}
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="image">Profile Image</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white"><i class="fas fa-image"></i></span>
                                </div>
                                <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" onchange="previewImage(event)">
                            </div>
                            <small class="text-muted">Allowed formats: JPG, JPEG, PNG. Max size: 2MB. Leave empty to keep current image.</small>
                            @error('image')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                            {{-- Current Image Display --}}
                            @if($team->image)
                                <div id="currentImageContainer" class="mt-2">
                                    <small class="text-muted">Current image:</small><br>
                                    <img src="{{ $team->image_url }}" alt="{{ $team->name }}" class="img-circle elevation-2" width="80" height="80" style="object-fit: cover;">
                                </div>
                            @endif

                            {{-- New Image Preview --}}
                            <div id="imagePreviewContainer" class="mt-2" style="display: none;">
                                <small class="text-muted">New image preview:</small><br>
                                <img id="imagePreview" src="#" alt="Preview" style="max-width: 150px; max-height: 150px; object-fit: cover;" class="img-thumbnail mt-1">
                            </div>
                        </div>
                    </div>

                    {{-- Row 3: Bio --}}
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="bio">Biography</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white"><i class="fas fa-book-open"></i></span>
                                </div>
                                <textarea name="bio" id="bio" class="form-control @error('bio') is-invalid @enderror"
                                          rows="4">{{ old('bio', $team->bio) }}</textarea>
                            </div>
                            @error('bio')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 4: Social Media Links --}}
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="facebook_url">Facebook URL</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i class="fab fa-facebook-f"></i></span>
                                </div>
                                <input type="url" name="facebook_url" id="facebook_url" class="form-control"
                                       value="{{ old('facebook_url', $team->facebook_url) }}" placeholder="https://facebook.com/...">
                            </div>
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="twitter_url">Twitter URL</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white"><i class="fab fa-twitter"></i></span>
                                </div>
                                <input type="url" name="twitter_url" id="twitter_url" class="form-control"
                                       value="{{ old('twitter_url', $team->twitter_url) }}" placeholder="https://twitter.com/...">
                            </div>
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="linkedin_url">LinkedIn URL</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i class="fab fa-linkedin-in"></i></span>
                                </div>
                                <input type="url" name="linkedin_url" id="linkedin_url" class="form-control"
                                       value="{{ old('linkedin_url', $team->linkedin_url) }}" placeholder="https://linkedin.com/...">
                            </div>
                        </div>
                    </div>

                    {{-- Row 5: Status --}}
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="is_active" value="1" id="is_active" class="custom-control-input" {{ old('is_active', $team->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">
                                    <i class="fas fa-check-circle text-success mr-1"></i> Active (Visible on website)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-right">
                    <a href="{{ route('admin.team.index') }}" class="btn btn-default">
                        <i class="fas fa-times mr-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-info px-4">
                        <i class="fas fa-save mr-1"></i> Update Member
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
        const previewContainer = document.getElementById('imagePreviewContainer');
        const currentContainer = document.getElementById('currentImageContainer');

        reader.onload = function() {
            if (reader.readyState === 2) {
                imagePreview.src = reader.result;
                previewContainer.style.display = 'block';
                if (currentContainer) {
                    currentContainer.style.display = 'none';
                }
            }
        }

        if (event.target.files && event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        } else {
            previewContainer.style.display = 'none';
            imagePreview.src = '#';
            if (currentContainer) {
                currentContainer.style.display = 'block';
            }
        }
    }
</script>
@endpush
@endsection
