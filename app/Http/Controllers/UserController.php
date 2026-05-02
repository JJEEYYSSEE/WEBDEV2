<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(){
        Log::info('UserController::index called');
        return "REMOVE USER";
    }

    public function userInputID($id){
        Log::info('UserController::userInputID called');
        $inputParameter = $id;
        return "The input parameter is: " . $inputParameter;
    }

    public function userInputParam($id, $name){
        Log::info('UserController::userInputParam called');
        $inputParameter = $id;
        return $name . ", " . "the input parameter is: " . $inputParameter;
    }

    public function userEditIDName($id, $name){
        Log::info('UserController::userEditIDName called');
        return "<a href='" . route('userDisplay', [$id, $name]) . "'>Edit User</a>";
    }

    public function userEditID($id){
        Log::info('UserController::userEditID called');
        return "<a href = '" . route('userIDOnly', [$id]) . "' > Edit ID Only </a>";
    }

      public function show()
    {
        return view('user-input');
    }

    public function addUser(Request $request)
    {$request->validate([
            'first_name' => ['required', 'min:2'],
            'last_name' => ['required'],
            'password' => ['required',],
            'email_address' => ['required', 'email', 'ends_with:@iskolarngbayan.pup.edu.ph']
        ],[
            'first_name.required' => 'baho imo',
            'last_name.required' => 'dili man yan imong last name',
            'password.required' => 'gikapoy man gyud',
            'email_address.required' => 'kapoy kaayo',
        ]);
        Log::info('User Input Form Submitted', [
            'first_name' => $request->input('first_name'),
            'middle_name' => $request->input('middle_name'),
            'last_name' => $request->input('last_name'),
            'password' => $request->input('password'),
            'email_address' => $request->input('email_address'),
        ]);

       $result = DB::table('users')->get();
       return $result;
    }
}
