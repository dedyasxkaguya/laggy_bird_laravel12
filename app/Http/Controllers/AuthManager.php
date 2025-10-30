<?php

namespace App\Http\Controllers;

use App\Models\player;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthManager extends Controller
{
    // public function login(){
    //     return view('')
    // }
    public function register(){
        return view('register');
    }
    function login(){
        return view('login');
    }
    public function loginPost(Request $request){
        $data = Auth::user();
        $request->validate([
            "email"=>"required",
            "password"=>"required"
        ]);
        $credentials = $request->only('email','password');
        if(Auth::attempt($credentials)){
            return redirect()->intended(route("gameplay",["player"=>$data->id]));   
            // return response()->json([
            //     "status"=>"success",
            //     "data"=>$data->id

            // ]);
        }else{
            // return redirect()->intended(route("login"))->with("message","Error , data is not found");
            return response()->json([
                "status"=>"failed",
                "data"=>"Your credential is not found",
                "credentials"=>$credentials
            ]);
        }
        
        // return response()->json([
        //     "status"=>"success",
        //     "input"=>$request->username,
        //     "data"=>$data
        // ]);
    }
    public function index(){
        return view('Playersdata',["posts" => player::all()]);
    }
}
