<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AboutController extends Controller
{
    //
    public function about(){
        Log::info('AboutController::about called');
        return "<marquee>About page</marquee>";
    }
    
    public function home(){
        Log::info('AboutController::home called');
        return "<h1>Home Page</h1>";
    }
}
