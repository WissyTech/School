<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Models\SchoolTemplate;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('price_naira')
            ->get();
        
        return view('landing.index', compact('plans'));
    }

    public function pricing()
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('price_naira')
            ->get();
        
        return view('landing.pricing', compact('plans'));
    }

    public function features()
    {
        return view('landing.features');
    }

    public function about()
    {
        return view('landing.about');
    }

    public function contact()
    {
        return view('landing.contact');
    }
}
