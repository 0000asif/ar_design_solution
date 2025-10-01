<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index');
    }
    public function manualJds()
    {
        return view('home.manual_jds');
    }
    public function manualJs()
    {
        return view('home.manual_js');
    }

    public function radiantDesign()
    {
        return view('home.radiant_design');
    }

    public function rescheck()
    {
        return view('home.rescheck');
    }

    public function plumbingDesign()
    {
        return view('home.plumbing_design');
    }

    public function electrical()
    {
        return view('home.electrical');
    }

    public function architecture()
    {
        return view('home.architecture');
    }

    public function materialTakeoff()
    {
        return view('home.material_takeoff');
    }

    public function priceQuote()
    {
        return view('home.price_quote');
    }
}
