@extends('dashboard.layout.admin')

@section('content')
<div class="row pt-4">
    <div class="col-md-8 offset-md-2">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-star mr-2"></i>Testimonial Details</h3>
                <div class="card-tools">
                    @if($testimonial->is_active)
                        <span class="badge badge-success">Published</span>
                    @else
                        <span class="badge badge-secondary">Hidden</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <img src="{{ $testimonial->client_image ?? 'https://ui-avatars.com/api/?name=' . urlencode($testimonial->client_name) }}"
                         class="img-circle elevation-2"
                         width="100" height="100"
                         style="object-fit: cover;">
                    <h3 class="mt-3">{{ $testimonial->client_name }}</h3>
                    <p class="text-muted">{{ $testimonial->client_position ?? 'Client' }}</p>
                    <div class="mt-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $testimonial->rating)
                                <i class="fas fa-star text-warning fa-lg"></i>
                            @else
                                <i class="far fa-star text-muted fa-lg"></i>
                            @endif
                        @endfor
                        <span class="ml-2">({{ $testimonial->rating }}/5)</span>
                    </div>
                </div>

                <div class="card card-outline card-warning mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-quote-left mr-2"></i>Testimonial Content</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0 font-italic">"{{ $testimonial->content }}"</p>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="info-box bg-light">
                            <div class="info-box-content">
                                <span class="info-box-text text-muted">Created At</span>
                                <span class="info-box-number">{{ $testimonial->created_at->format('F d, Y h:i A') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light">
                            <div class="info-box-content">
                                <span class="info-box-text text-muted">Last Updated</span>
                                <span class="info-box-number">{{ $testimonial->updated_at->format('F d, Y h:i A') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-12 text-center">
                        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-default">
                            <i class="fas fa-arrow-left mr-1"></i> Back
                        </a>
                        <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" class="btn btn-info">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                        <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
