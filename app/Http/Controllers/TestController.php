<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function add_data(Request $request) {
        $testdata = new Test();
        $testdata->nama = $request->nama;
        $testdata->email = $request->email;
        $testdata->password = $request->password;

        $testdata->save();

        return redirect()->back();
    }
}
