<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\UpdateSkillRequest;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $skills = Skill::all(); // Mengambil semua data skill dari tabel `skills`
        return view('admin_views.skill.index', compact('skills'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Skill::create([
            'name' => $request->name,
            'description' => 'haha',
        ]);

        return redirect('/admin-skill')->with('success', 'Skill berhasil ditambahkan.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Skill $skill)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skill $skill)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    $skill = Skill::findOrFail($id);

    $skill->update([
        'name' => $request->name,
    ]);

    return redirect('/admin-skill')->with('success', 'Skill berhasil diperbarui.');
}

public function destroy($id)
{
    $skill = Skill::findOrFail($id);
    $skill->delete();

    return redirect('/admin-skill')->with('success', 'Skill berhasil dihapus.');
}

}
