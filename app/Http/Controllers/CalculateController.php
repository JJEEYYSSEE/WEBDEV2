<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculateController extends Controller
{
    //
    public function index($num1, $num2){
        $sum = $this -> addNumbers($num1, $num2);
        $difference = $this -> subNumbers($num1, $num2);
        return  "<h1> Difference: " . $difference ."</h1>"
              . "<h1> Sum: " . $sum ."</h1>"; 
    }

    public function addNumbers($param1, $param2){
        return $param1 + $param2;
    }

    private function subNumbers($param1, $param2){
        return $param1 - $param2;
    }
    
}
