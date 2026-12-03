<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.index');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function apply()
    {
        return view('pages.apply');
    }

    public function apply38c5()
    {
        return view('pages.apply38c5');
    }

    public function apply6d03()
    {
        return view('pages.apply6d03');
    }

    public function applya02c()
    {
        return view('pages.applya02c');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function donate()
    {
        return view('pages.donate');
    }

    public function donate4f5f()
    {
        return view('pages.donate4f5f');
    }

    public function donatebd14()
    {
        return view('pages.donatebd14');
    }

    public function donatee604()
    {
        return view('pages.donatee604');
    }

    public function events()
    {
        return view('pages.events');
    }

    public function resources()
    {
        return view('pages.resources');
    }

    public function testimonials()
    {
        return view('pages.testimonials');
    }

    public function testimonials4dc3()
    {
        return view('pages.testimonials4dc3');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function terms()
    {
        return view('pages.terms');
    }

    public function portalPreview()
    {
        return view('pages.portal-preview', [
            'portalUser' => auth()->user(),
        ]);
    }
}
