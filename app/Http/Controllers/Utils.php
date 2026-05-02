<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class utils extends Controller
{
    public function product ($param1, $param2){
        Log::info('utils::product called');
        return $param1 * $param2;
    }  
   public function quotient ($param1, $param2){
       Log::info('utils::quotient called');
       return $param1 / $param2;
    }
}