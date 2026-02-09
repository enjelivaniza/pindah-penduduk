<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pindah;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $pindahs = Pindah::with('user')->latest()->get();
        return view('home', compact('pindahs'));
    }
}
