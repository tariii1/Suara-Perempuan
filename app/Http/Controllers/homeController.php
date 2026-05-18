<?php

namespace App\Http\Controllers;

// Di sini TIDAK PERLU menulis: use App\Http\Controllers\Controller;
// Karena file homeController dan Controller berada di folder yang SAMA.

class homeController extends Controller
{
    public function index()
    {
        return view('home');
    }
}