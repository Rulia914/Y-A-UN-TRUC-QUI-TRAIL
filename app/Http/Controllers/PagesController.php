<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PagesController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }
}
