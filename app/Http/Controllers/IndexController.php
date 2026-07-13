<?php

namespace App\Http\Controllers;
use App\Http\Controllers\AboutController; 
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function __invoke(Request $request){
        return view('index');
    }
    
}
