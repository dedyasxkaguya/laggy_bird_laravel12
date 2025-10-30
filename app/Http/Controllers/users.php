<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class users extends Controller
{
    private $users = [
        [
            "id"=>0,
            "username"=>"Kang Dedy Mulyadi",
            "level"=>1
        ],
        [
            "id"=>1,
            "username"=>"Prabowo Subianto",
            "level"=>2
        ],
        [
            "id"=>2,
            "username"=>"Ganjar Pranowo",
            "level"=>5
        ],
        [
            "id"=>3,
            "username"=>"Anies Baswedan",
            "level"=>3
        ],
    ];

    public function index(){
        return response()->json([
            "status"=>"success",
            "data"=> $this->users
        ]);
    }

}
