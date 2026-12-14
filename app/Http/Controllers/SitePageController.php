<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use App\Models\SiteSetting;

class SitePageController extends Controller
{
    private function contents(): array
    {
        return SiteContent::all()->keyBy('section')->all();
    }

    public function about() { return view('about', ['contents' => $this->contents(), 'siteSettings' => SiteSetting::values()]); }
    public function whyUs() { return view('why-us', ['contents' => $this->contents(), 'siteSettings' => SiteSetting::values()]); }
    public function contact() { return view('contact', ['contents' => $this->contents(), 'siteSettings' => SiteSetting::values()]); }
    public function owner() { return view('owner', ['contents' => $this->contents(), 'siteSettings' => SiteSetting::values()]); }
}
