<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function beranda()
    {
        return view('beranda');
    }

    public function dataDiri()
    {
        return view('data-diri');
    }

    public function aktivitas()
    {
        return view('aktivitas');
    }

    public function kontak()
    {
        return view('kontak');
    }
}
