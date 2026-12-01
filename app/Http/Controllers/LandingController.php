<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()) {
            return app(HomeController::class)->index($request);
        }

        return view('landing');
    }
}
