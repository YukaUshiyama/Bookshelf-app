<?php

namespace App\Http\Controllers;

class GenreController extends Controller
{
    public function index()
    {
        return view('genres.index');
    }
}
