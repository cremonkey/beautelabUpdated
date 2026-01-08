<?php

namespace App\Http\Controllers;

use App\Models\Home;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Display the about page
     */
    public function index(): View
    {
        $home = Home::first() ?? new Home();
        
        return view('pages.about', compact('home'));
    }
}
