<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $members = Team::latest()->paginate(10);
        return view('dashboard.team.index', compact('members'));
    }

    public function create()
    {
        return view('dashboard.team.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',          // <--- required
        'position' => 'required|string|max:255',      // <--- required
        'image' => 'nullable|string|max:255',
        'bio' => 'nullable|string',
        'facebook_url' => 'nullable|url',
        'twitter_url' => 'nullable|url',
        'linkedin_url' => 'nullable|url',
        'is_active' => 'boolean'
    ]);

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
            'name' => 'required|string|max:255',           // <--- full_name → name
            'position' => 'required|string|max:255',       // <--- specialization → position
            'image' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'facebook_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'is_active' => 'boolean'
        ]);

        $team->update($validated);

        return redirect()->route('admin.team.index')
            ->with('success', 'Team member updated successfully.');
    }

    public function destroy(Team $team)
    {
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
    Team::withTrashed()->findOrFail($id)->forceDelete();
    return redirect()->back()->with('success', 'Team member permanently deleted.');
}

// حذف نهائي لكل الأعضاء في السلة
public function forceDeleteAll()
{
    Team::onlyTrashed()->forceDelete();
    return redirect()->back()->with('success', 'Trash cleared successfully.');
}
}
