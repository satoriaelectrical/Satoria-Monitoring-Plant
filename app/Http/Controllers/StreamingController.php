<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StreamingController extends Controller
{
    public function streaming1(){
        return view ('admin.streaming.line1.streaming1');
    }
    public function streaming2(){
        return view ('admin.streaming.line2.streaming2');
    }
    public function streaming3(){
        return view ('admin.streaming.line3.streaming3');
    }
}
