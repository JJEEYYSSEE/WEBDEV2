<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    //
    public function about(){
        return "<marquee>About page</marquee>";
    }
    
    public function home(){
        return "<h1>Home Page</h1>";
    }
}
