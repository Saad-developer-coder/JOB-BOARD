<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    //
    function index()
    {
        return view('home');
    }

     function about()
    {
        return view('about',['pageabout' => 'About page']);
    }
     function contact()
    {
        return view('contact',['pagecontact' => ' Contact page']);
    }
}
