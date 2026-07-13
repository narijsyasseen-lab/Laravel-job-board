<?php

namespace App\Http\Controllers;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ContactController;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return view('contact', ['pageTitle' => "Contact Page"]);
    }
}
