<?php

namespace App\Http\Controllers;

use App\Models\Homepage;
use App\Models\PricePage;
use Illuminate\Http\Request;

class TextController extends Controller
{
    public function homepage()
    {
        $homepage = Homepage::first();
        return view('admin.page.homepage',compact('homepage'));
    }
    public function faqpagetext()
    {
        $homepage = Homepage::first();
        return view('admin.page.faqpagetext',compact('homepage'));
    }

    public function updatehomepage(Request $request, $id)
    {
           $request->validate([
            'reffer_text'        => 'nullable|string|max:255',
            'price_quote_title'  => 'nullable|string|max:255',
            'price_quote_desc'   => 'nullable|string|max:255',
            'price_quote_button' => 'nullable|string|max:255',
            'hero_title'         => 'nullable|string|max:255',
            'hero_desc'          => 'nullable|string',
            'hero_button'        => 'nullable|string|max:255',
            'service_title'      => 'nullable|string|max:255',
            'service_desc'       => 'nullable|string|max:255',
            'service_end'        => 'nullable|string|max:255',
            'rush_title'         => 'nullable|string|max:255',
            'rush_desc'          => 'nullable|string|max:255',
            'review_title'       => 'nullable|string|max:255',
            'review_desc'        => 'nullable|string|max:255',
            'faq_title'          => 'nullable|string|max:255',
            'faq_subtitle'        => 'nullable|string|max:255',
            'artical_title'      => 'nullable|string|max:255',
            'artical_desc'       => 'nullable|string|max:255',
        ]);
        $homepage = Homepage::find($id);
        $homepage->update($request->all());
        return back()->with('success','Successfully Updated!');
    }

    public function pricepage()
     {
        $pricePage = PricePage::first();
        return view('admin.page.pricepage',compact('pricePage'));
    }

    public function updatepricepage(Request $request, $id){
        $request->validate([
            'hero_title'                 => 'nullable|string|max:255',
            'hero_desc'                  => 'nullable|string|max:255',
            'pricing_title'              => 'nullable|string|max:255',
            'pricing_subtitle'           => 'nullable|string|max:255',
            'project_details_text'       => 'nullable|string|max:255',
            'project_details_subtitle'   => 'nullable|string|max:255',
        ]);
        $pricepage = PricePage::find($id);
        $pricepage->update($request->all());
        return back()->with('success','Successfully Updated!');
    }
}
