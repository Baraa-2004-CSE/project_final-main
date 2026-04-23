<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::latest();

        // Filter by status (Active/Inactive)
        if ($request->filled('status')) {
            if ($request->status == 'active') {
                $query->where('is_active', true);
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $testimonials = $query->paginate(10);
        return view('dashboard.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        $roles = [
            'Manager',
            'Doctor',
            'Engineer',
            'Lawyer',
            'Teacher',
            'Student',
            'Business Owner',
            'Employee',
            'Regular Customer'
        ];
        return view('dashboard.testimonials.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_role' => 'required|string|max:255',
            'client_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'is_active' => 'nullable|boolean'
        ]);

        // Set is_active value (0 if not checked)
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // Upload image if exists
        if ($request->hasFile('client_image')) {
            $path = $request->file('client_image')->store('testimonials', 'public');
            $validated['client_image'] = $path;
        }

        Testimonial::create($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial created successfully.');
    }

    public function edit(Testimonial $testimonial)
    {
        $roles = [
            'Manager',
            'Doctor',
            'Engineer',
            'Lawyer',
            'Teacher',
            'Student',
            'Business Owner',
            'Employee',
            'Regular Customer'
        ];
        return view('dashboard.testimonials.edit', compact('testimonial', 'roles'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_role' => 'required|string|max:255',
            'client_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'is_active' => 'nullable|boolean'
        ]);

        // Set is_active value (0 if not checked)
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // Upload new image if exists
        if ($request->hasFile('client_image')) {
            // Delete old image if exists
            if ($testimonial->client_image && Storage::disk('public')->exists($testimonial->client_image)) {
                Storage::disk('public')->delete($testimonial->client_image);
            }
            $path = $request->file('client_image')->store('testimonials', 'public');
            $validated['client_image'] = $path;
        }

        $testimonial->update($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        // Delete image before deleting testimonial
        if ($testimonial->client_image && Storage::disk('public')->exists($testimonial->client_image)) {
            Storage::disk('public')->delete($testimonial->client_image);
        }
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial deleted successfully.');
    }

    public function show(Testimonial $testimonial)
    {
        return view('dashboard.testimonials.show', compact('testimonial'));
    }

    public function trash()
    {
        $testimonials = Testimonial::onlyTrashed()->paginate(10);
        return view('dashboard.testimonials.trash', compact('testimonials'));
    }

    public function restore($id)
    {
        Testimonial::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Testimonial restored successfully.');
    }

    public function restoreAll()
    {
        Testimonial::onlyTrashed()->restore();
        return back()->with('success', 'All testimonials restored successfully.');
    }

    public function forceDelete($id)
    {
        $testimonial = Testimonial::withTrashed()->findOrFail($id);
        // Delete image permanently
        if ($testimonial->client_image && Storage::disk('public')->exists($testimonial->client_image)) {
            Storage::disk('public')->delete($testimonial->client_image);
        }
        $testimonial->forceDelete();
        return back()->with('success', 'Testimonial permanently deleted.');
    }

    public function forceDeleteAll()
    {
        $testimonials = Testimonial::onlyTrashed()->get();
        // Delete all images
        foreach ($testimonials as $testimonial) {
            if ($testimonial->client_image && Storage::disk('public')->exists($testimonial->client_image)) {
                Storage::disk('public')->delete($testimonial->client_image);
            }
        }
        Testimonial::onlyTrashed()->forceDelete();
        return back()->with('success', 'Trash cleared successfully.');
    }
}
