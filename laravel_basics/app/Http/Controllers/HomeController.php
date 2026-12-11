<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $title = "Welcome to Laravel";
        $features = ["Routes", "Controllers", "Blade Templates"];

        return view('home', compact('title', 'features'));
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }
}
