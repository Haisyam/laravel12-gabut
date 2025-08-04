<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Popup;
use Illuminate\Http\Request;

class PopupController extends Controller
{
    public function index()
    {
        $popups = Popup::latest()->get();
        return view('dashboard.popups.index', compact('popups'));
    }

    public function create()
    {
        return view('dashboard.popups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'is_active' => 'nullable|boolean'
        ]);
        if ($request->is_active) {
            Popup::where('is_active', true)->update(['is_active' => false]);
        }
        Popup::create([
            'title' => $request->title,
            'content' => $request->content,
            'is_active' => $request->has('is_active')
        ]);
        return redirect()->route('dashboard.popups.index')->with('success', 'Popup berhasil ditambah');
    }

    public function edit(Popup $popup)
    {
        return view('dashboard.popups.edit', compact('popup'));
    }

    public function update(Request $request, Popup $popup)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'is_active' => 'nullable|boolean'
        ]);
        if ($request->is_active) {
            Popup::where('is_active', true)->update(['is_active' => false]);
        }
        $popup->update([
            'title' => $request->title,
            'content' => $request->content,
            'is_active' => $request->has('is_active')
        ]);
        return redirect()->route('dashboard.popups.index')->with('success', 'Popup berhasil diupdate');
    }

    public function destroy(Popup $popup)
    {
        $popup->delete();
        return back()->with('success', 'Popup berhasil dihapus');
    }
}
