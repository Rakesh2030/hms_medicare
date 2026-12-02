<?php

namespace App\Http\Controllers;

use App\Services\HomePageService;

class SiteHomeController extends Controller
{
    public function index(HomePageService $service)
    {
        // Change 'site.home' if your home view has another name
        return view('site.home', $service->data());
    }
}
