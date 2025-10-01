<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeamMember;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
   

    public function index()
    {
        $members = TeamMember::orderBy('sort_order')->paginate(15);
        return view('admin.teamtable', compact('members'));
    }

    public function create()
    {
        return view('admin.teamfoam');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'social_link' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ]);

// checkbox ko 0/1 me convert
$data['is_active'] = $request->has('is_active') ? 1 : 0;


        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('team', 'public');
            $data['image'] = $path;
        }

        $data['is_active'] = $request->has('is_active');

        TeamMember::create($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member created.');
    }

    public function edit(TeamMember $team)
    {
        // route model binding if you name param {team}
        return view('admin.teamupdatefoam', ['member' => $team]);
    }

    public function update(Request $request, TeamMember $team)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'social_link' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ]);
        
// checkbox ko 0/1 me convert
$data['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('image')) {
            // delete old
            if ($team->image) {
                Storage::disk('public')->delete($team->image);
            }
            $path = $request->file('image')->store('team', 'public');
            $data['image'] = $path;
        }

        $data['is_active'] = $request->has('is_active');

        $team->update($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated.');
    }

    public function destroy(TeamMember $team)
    {
        if ($team->image) {
            Storage::disk('public')->delete($team->image);
        }
        $team->delete();

        return redirect()->route('admin.team.index')->with('success', 'Team member deleted.');
    }
}
