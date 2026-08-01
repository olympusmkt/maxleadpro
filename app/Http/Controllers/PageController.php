<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the minimalist home/landing page.
     */
    public function index()
    {
        $stats = [
            'total_leads' => Lead::count(),
            'total_searches' => Lead::distinct('search_query')->count('search_query'),
            'with_email' => Lead::whereNotNull('email')->count(),
            'with_phone' => Lead::whereNotNull('phone')->count(),
        ];
        
        return view('welcome', compact('stats'));
    }
}
