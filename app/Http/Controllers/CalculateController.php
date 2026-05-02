<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
 
class CalculateController extends Controller
{
    public function index($num1, $num2){    
 
    Log::info("==========START Index Function==========");
 
    $utils =  new utils();
 
        $product = $utils -> product($num1, $num2);
        Log::info("Product of $num1 and $num2 is: $product");
        $quotient = $utils -> quotient($num1, $num2);
        Log::info("Quotient of $num1 and $num2 is: $quotient");
        $sum = $this -> addNumbers($num1, $num2);
        Log::info("Sum of $num1 and $num2 is: $sum");
        $difference = $this -> subNumbers($num1, $num2);
        Log::info("Difference of $num1 and $num2 is: $difference");
       
 
    Log::info("==========END Index Function==========");
        //return view('calculate', compact('product', 'quotient', 'sum', 'difference'));
        return view('pricing', compact('product', 'quotient', 'sum', 'difference'));
 
    }
 
 
    public function addNumbers($param1, $param2){
        Log::info('CalculateController::addNumbers called');
        return $param1 + $param2;
    }
 
    private function subNumbers($param1, $param2){
        Log::info('CalculateController::subNumbers called');
        return $param1 - $param2;
    }    
}