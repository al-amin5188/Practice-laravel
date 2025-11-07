<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    //home page function
    public function home(){
        return view('home');
    }

    //about page function
    public function about(){
        return view('about');
    }
}
