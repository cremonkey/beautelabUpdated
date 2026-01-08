<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ResearchController extends Controller
{
    /**
     * Display the research page
     */
    public function index(): View
    {
        $researchItems = \App\Models\Research::orderBy('order')->get();
        return view('pages.research', compact('researchItems'));
    }
}
