<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', ['urls' => auth()->user()->urls()->paginate(10)]);
    }
}
