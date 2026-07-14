<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\PatientCount;

class HomeController extends Controller
{
    public function index()
    {
        $latestNews   = News::where('is_published', true)->latest('published_at')->take(3)->get();
        $totalPatients = PatientCount::sum('count');
        return view('public.home', compact('latestNews', 'totalPatients'));
    }

    public function layanan()
    {
        return view('public.layanan');
    }
}
