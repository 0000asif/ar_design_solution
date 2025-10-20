<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Design;
use App\Models\Faq;
use App\Models\Hero;
use App\Models\Pricing;
use App\Models\Requirement;
use App\Models\Review;
use App\Models\Services;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = Services::where('is_active', '1')->get();
        $setting = Setting::first();
        $blogs = Blog::latest()->get();
        $reviews = Review::latest()->get();
        return view('home.index', compact('services', 'setting', 'blogs', 'reviews'));
    }

    public function blogshow($slug)
    {
        $blog = Blog::where('slug', $slug)->first();
        return view('home.blogshow', compact('blog'));
    }

    public function manualJds()
    {
        $hero = Hero::where('type', 'jds')->first();
        $pricing = Pricing::where('type', 'jds')->first();
        $requirement = Requirement::where('type', 'jds')->first();
        $faqs = Faq::where('type', 'jds')->get();
        return view('home.manual_jds', compact('hero', 'pricing', 'requirement', 'faqs'));
    }
    public function manualJs()
    {
        $hero = Hero::where('type', 'js')->first();
        $pricing = Pricing::where('type', 'js')->first();
        $blockloadprice = Pricing::where('type', 'js')->where('status', '1')->first();
        $requirement = Requirement::where('type', 'js')->first();
        $blockloadrequirement = Requirement::where('type', 'js')->where('status', '1')->first();
        $faqs = Faq::where('type', 'js')->get();
        return view('home.manual_js', compact('hero', 'pricing', 'requirement', 'faqs', 'blockloadprice', 'blockloadrequirement'));
    }

    public function radiantDesign()
    {
        $hero = Hero::where('type', 'radiant')->first();
        $pricing = Pricing::where('type', 'radiant')->first();
        $requirement = Requirement::where('type', 'radiant')->first();
        $faqs = Faq::where('type', 'radiant')->get();
        return view('home.radiant_design', compact('hero', 'pricing', 'requirement', 'faqs'));
    }

    public function rescheck()
    {
        $hero = Hero::where('type', 'rescheck')->first();
        $pricing = Pricing::where('type', 'rescheck')->first();
        $requirement = Requirement::where('type', 'rescheck')->first();
        $faqs = Faq::where('type', 'rescheck')->get();
        return view('home.rescheck', compact('hero', 'pricing', 'requirement', 'faqs'));
    }

    public function plumbingDesign()
    {
        $hero = Hero::where('type', 'plumbing')->first();
        $pricing = Pricing::where('type', 'plumbing')->first();
        $requirement = Requirement::where('type', 'plumbing')->first();
        $faqs = Faq::where('type', 'plumbing')->get();

        return view('home.plumbing_design', compact('hero', 'pricing', 'requirement', 'faqs'));
    }

    public function electrical()
    {
        $hero = Hero::where('type', 'electrical')->first();
        $pricing = Pricing::where('type', 'electrical')->first();
        $requirement = Requirement::where('type', 'electrical')->first();
        $faqs = Faq::where('type', 'electrical')->get();

        return view('home.electrical', compact('hero', 'pricing', 'requirement', 'faqs'));
    }

    public function architecture()
    {
        $hero = Hero::where('type', 'architecture')->first();
        $pricing = Pricing::where('type', 'architecture')->first();
        $requirement = Requirement::where('type', 'architecture')->first();
        $faqs = Faq::where('type', 'architecture')->get();
        $categories = Category::get();

        $designs = Design::with('category:id,name')
            ->orderBy('id', 'desc')
            ->get();

        return view('home.architecture', compact('hero', 'pricing', 'requirement', 'faqs', 'categories', 'designs'));
    }

    // Optional API endpoint (for AJAX fetching)
    public function getDesigns()
    {
        $designs = Design::with('category:id,name')->get();
        return response()->json($designs);
    }

    public function materialTakeoff()
    {
        $hero = Hero::where('type', 'material')->first();
        $pricing = Pricing::where('type', 'material')->first();
        $requirement = Requirement::where('type', 'material')->first();
        $faqs = Faq::where('type', 'material')->get();

        return view('home.material_takeoff', compact('hero', 'pricing', 'requirement', 'faqs'));
    }

    public function priceQuote()
    {
        $pricings = Pricing::get();
        return view('home.price_quote', compact('pricings'));
    }
}
