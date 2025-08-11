<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $url = env('URL_SERVER_API');
        $properties = Http::get($url . '/properties')->json();

        return view('home', ['properties' => $properties]);
    }
}

