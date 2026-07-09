<?php

namespace App\Http\Controllers;

class Line3Controller extends Controller
{
    public function bfs()
    {
        return view('admin.line3.bfs');
    }

    public function autoclave3()
    {
        return view('admin.line3.autoclave');
    }

    public function packaging3()
    {
        return view('admin.line3.packaging');
    }
}
