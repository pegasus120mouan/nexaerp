<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('frontend.pages.home');
    }

    public function features()
    {
        return view('frontend.pages.features');
    }

    public function pricing()
    {
        return view('frontend.pages.pricing');
    }
}
