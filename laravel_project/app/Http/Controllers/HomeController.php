<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $title = "Welcome to Student Management";
        return view('home', compact('title'));
    }

    public function about()
    {
        $college = "ABC College";
        return view('about', compact('college'));
    }
}
