<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{

    public function index(Request $request)
    {
        $query = Team::latest();

        // فلترة حسب الحالة (Active/Inactive)
        if ($request->filled('status')) {
            if ($request->status == 'active') {
                $query->where('is_active', true);
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            }
        }

        $members = $query->paginate(10);
        return view('dashboard.team.index', compact('members'));
    }

    public function create()
    {
        return view('dashboard.team.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'bio' => 'nullable|string',
            'facebook_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'is_active' => 'nullable|boolean'  // ← تغيير هنا
        ]);

        // تعيين قيمة is_active (0 إذا ما جاتش)
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;  // ← إضافة هذا السطر

        // رفع الصورة إذا وجدت
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('team', 'public');
            $validated['image'] = $path;
        }

        Team::create($validated);

        return redirect()->route('admin.team.index')
            ->with('success', 'Team member created successfully.');
    }

    public function edit(Team $team)
    {
        return view('dashboard.team.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'bio' => 'nullable|string',
            'facebook_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'is_active' => 'nullable|boolean'  // ← تغيير هنا
        ]);

        // تعيين قيمة is_active (0 إذا ما جاتش)
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;  // ← إضافة هذا السطر

        // رفع الصورة الجديدة إذا وجدت
        if ($request->hasFile('image')) {
            // حذف الصورة القديمة إذا كانت موجودة
            if ($team->image && Storage::disk('public')->exists($team->image)) {
                Storage::disk('public')->delete($team->image);
            }
            $path = $request->file('image')->store('team', 'public');
            $validated['image'] = $path;
        }

        $team->update($validated);

        return redirect()->route('admin.team.index')
            ->with('success', 'Team member updated successfully.');
    }

    public function destroy(Team $team)
    {
        // حذف الصورة قبل حذف العضو
        if ($team->image && Storage::disk('public')->exists($team->image)) {
            Storage::disk('public')->delete($team->image);
        }

        $team->delete();
        return redirect()->route('admin.team.index')
            ->with('success', 'Team member deleted successfully.');
    }

    public function show(Team $team)
    {
        return view('dashboard.team.show', compact('team'));
    }

    // عرض سلة المحذوفات
    public function trash()
    {
        $members = Team::onlyTrashed()->paginate(10);
        return view('dashboard.team.trash', compact('members'));
    }

    // استعادة عضو واحد
    public function restore($id)
    {
        Team::withTrashed()->findOrFail($id)->restore();
        return redirect()->back()->with('success', 'Team member restored successfully.');
    }

    // استعادة كل الأعضاء
    public function restoreAll()
    {
        Team::onlyTrashed()->restore();
        return redirect()->back()->with('success', 'All team members restored successfully.');
    }

    // حذف نهائي لعضو واحد
    public function forceDelete($id)
    {
        $team = Team::withTrashed()->findOrFail($id);

        // حذف الصورة نهائياً
        if ($team->image && Storage::disk('public')->exists($team->image)) {
            Storage::disk('public')->delete($team->image);
        }

        $team->forceDelete();
        return redirect()->back()->with('success', 'Team member permanently deleted.');
    }

    // حذف نهائي لكل الأعضاء في السلة
    public function forceDeleteAll()
    {
        $teams = Team::onlyTrashed()->get();

        // حذف صور كل الأعضاء
        foreach ($teams as $team) {
            if ($team->image && Storage::disk('public')->exists($team->image)) {
                Storage::disk('public')->delete($team->image);
            }
        }

        Team::onlyTrashed()->forceDelete();
        return redirect()->back()->with('success', 'Trash cleared successfully.');
    }
}
