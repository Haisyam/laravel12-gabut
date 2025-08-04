<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function index()
    {
        $carousels = Carousel::latest()->get();
        return view('dashboard.carousels.index', compact('carousels'));
    }

    public function create()
    {
        return view('dashboard.carousels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048',
            'caption' => 'nullable|string'
        ]);
        $path = $request->file('image')->store('carousels', 'public');
        Carousel::create([
            'image' => $path,
            'caption' => $request->caption
        ]);
        return redirect()->route('dashboard.carousels.index')->with('success', 'Berhasil tambah gambar');
    }

    public function edit(Carousel $carousel)
    {
        return view('dashboard.carousels.edit', compact('carousel'));
    }

    public function update(Request $request, Carousel $carousel)
    {
        $request->validate([
            'image' => 'nullable|image|max:2048',
            'caption' => 'nullable|string'
        ]);
        $data = ['caption' => $request->caption];
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($carousel->image);
            $data['image'] = $request->file('image')->store('carousels', 'public');
        }
        $carousel->update($data);
        return redirect()->route('dashboard.carousels.index')->with('success', 'Berhasil update');
    }

    public function destroy(Carousel $carousel)
    {
        Storage::disk('public')->delete($carousel->image);
        $carousel->delete();
        return back()->with('success', 'Berhasil hapus');
    }
}
