<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FallbackController extends Controller
{
    public function displayErrorImage()
    {
        Log::info('FallbackController::displayErrorImage called');
        $imagePath = base_path('resources/images/baby.jpg');
        return response()->file($imagePath);
    }
}
