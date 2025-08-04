<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Linktree;
use Illuminate\Http\Request;

class LinktreeController extends Controller
{
    public function index()
    {
        $linktrees = Linktree::latest()->get();
        return view('dashboard.linktrees.index', compact('linktrees'));
    }

    public function create()
    {
        return view('dashboard.linktrees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'url' => 'required|url',
            'icon' => 'nullable|string'
        ]);
        Linktree::create($request->only(['title', 'url', 'icon']));
        return redirect()->route('dashboard.linktrees.index')->with('success', 'Linktree berhasil ditambah');
    }

    public function edit(Linktree $linktree)
    {
        return view('dashboard.linktrees.edit', compact('linktree'));
    }

    public function update(Request $request, Linktree $linktree)
    {
        $request->validate([
            'title' => 'required|string',
            'url' => 'required|url',
            'icon' => 'nullable|string'
        ]);
        $linktree->update($request->only(['title', 'url', 'icon']));
        return redirect()->route('dashboard.linktrees.index')->with('success', 'Linktree berhasil diupdate');
    }

    public function destroy(Linktree $linktree)
    {
        $linktree->delete();
        return back()->with('success', 'Linktree berhasil dihapus');
    }
}
