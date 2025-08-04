<?php
namespace App\Http\Controllers;

use App\Models\Carousel;
use App\Models\Linktree;
use App\Models\Popup;

class HomeController extends Controller
{
    public function index()
    {
        $carousels = Carousel::all();
        $linktrees = Linktree::all();
        $popup = Popup::where('is_active', true)->first();
        return view('home', compact('carousels', 'linktrees', 'popup'));
    }
}
