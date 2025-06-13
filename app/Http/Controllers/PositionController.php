<?php
namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions = Position::all();
        return view('admin_views.position.index', compact('positions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:positions,name',
            'description' => 'nullable|string',
        ]);

        Position::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect('/admin-position')->with('success', 'Position berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $position = Position::findOrFail($id);
        $position->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect('/admin-position')->with('success', 'Position berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $position = Position::findOrFail($id);
        $position->delete();

        return redirect('/admin-position')->with('success', 'Position berhasil dihapus.');
    }
}
