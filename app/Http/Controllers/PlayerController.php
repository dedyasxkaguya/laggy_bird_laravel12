<?php

namespace App\Http\Controllers;

use PhpParser\Token;
use App\Models\player;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PlayerController extends Controller
{
    public function storeData(Request $request)  {
        $data = new player();
        $data->username=$request->username;
        $data->password=Hash::make($request->password);
        $data->email=$request->email;
        $data->token=Str::random(10);
        $data->level=4;
            $data->save();
        return redirect()->route('login');
    }
}
