@extends('dashboard.layout.admin')

@section('content')
<div class="row pt-4">
    <div class="col-12">
        <div class="card card-warning card-outline shadow-sm">
            <div class="card-header align-items-center d-flex justify-content-between">
                <h3 class="card-title flex-grow-1"><b>Testimonials</b> Management</h3>
                <div class="d-flex" style="gap: 10px;">
                    {{-- زر Trash --}}
                    <a href="{{ route('admin.testimonials.trash') }}" class="btn btn-warning btn-sm shadow-sm">
                        <i class="fas fa-trash-alt mr-1"></i> Trash
                    </a>
                    {{-- زر Add New Testimonial --}}
                    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary shadow-sm">
                        <i class="fas fa-plus-circle mr-1"></i> Add New Testimonial
                    </a>
                </div>
            </div>

            {{-- Filter Section --}}
            <div class="card-body border-bottom bg-light">
                <form method="GET" action="{{ route('admin.testimonials.index') }}" class="form-inline">
                    <div class="form-group mr-2">
                        <label class="mr-1 font-weight-bold">Status:</label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="">All</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Only</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                        </select>
                    </div>
                    <div class="form-group mr-2">
                        <label class="mr-1 font-weight-bold">Rating:</label>
                        <select name="rating" class="form-control form-control-sm">
                            <option value="">All Ratings</option>
                            <option value="5" {{ request('rating') == 5 ? 'selected' : '' }}>★★★★★ (5/5)</option>
                            <option value="4" {{ request('rating') == 4 ? 'selected' : '' }}>★★★★☆ (4/5)</option>
                            <option value="3" {{ request('rating') == 3 ? 'selected' : '' }}>★★★☆☆ (3/5)</option>
                            <option value="2" {{ request('rating') == 2 ? 'selected' : '' }}>★★☆☆☆ (2/5)</option>
                            <option value="1" {{ request('rating') == 1 ? 'selected' : '' }}>★☆☆☆☆ (1/5)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm btn-secondary ml-2">
                        <i class="fas fa-undo-alt mr-1"></i> Clear
                    </a>
                </form>
            </div>

            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 5%">ID</th>
                            <th style="width: 20%">Client</th>
                            <th style="width: 30%">Content</th>
                            <th style="width: 10%">Rating</th>
                            <th style="width: 10%">Status</th>
                            <th style="width: 10%">Role</th>
                            <th style="width: 15%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($testimonials as $testimonial)
                        <tr>
                            <td class="align-middle font-weight-bold">#{{ $testimonial->id }}</td>
                            <td class="align-middle">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $testimonial->image_url }}"
                                         class="img-circle elevation-2 mr-3"
                                         width="50" height="50"
                                         style="object-fit: cover;">
                                    <div>
                                        <div class="font-weight-bold">{{ $testimonial->client_name }}</div>
                                        <small class="text-muted">{{ $testimonial->client_role ?? 'Client' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle">
                                <div class="text-muted">
                                    <i class="fas fa-quote-left text-warning mr-1"></i>
                                    {{ Str::limit($testimonial->content, 80) }}
                                </div>
                            </td>
                            <td class="align-middle text-center">
                                <div class="d-flex" style="gap: 3px;">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $testimonial->rating)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-muted"></i>
                                        @endif
                                    @endfor
                                </div>
                                <small class="text-muted">{{ $testimonial->rating }}/5</small>
                            </td>
                            <td class="align-middle text-center">
                                @if($testimonial->is_active)
                                    <span class="badge badge-success p-2 px-3 shadow-sm">
                                        <i class="fas fa-check-circle mr-1"></i> Active
                                    </span>
                                @else
                                    <span class="badge badge-danger p-2 px-3 shadow-sm">
                                        <i class="fas fa-ban mr-1"></i> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-info p-2 px-3 shadow-sm">{{ $testimonial->client_role ?? 'N/A' }}</span>
                            </td>
                            <td class="text-center align-middle">
                                <div class="d-flex justify-content-center" style="gap: 8px;">
                                    <a href="{{ route('admin.testimonials.show', $testimonial->id) }}" class="btn btn-sm btn-success shadow-sm" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" class="btn btn-sm btn-info shadow-sm text-white" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this testimonial?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger shadow-sm" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center p-5">
                                    <i class="fas fa-star fa-3x text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">No testimonials found</h5>
                                    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-warning mt-2">
                                        <i class="fas fa-plus-circle mr-1"></i> Add your first testimonial
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer clearfix">
                {{ $testimonials->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
