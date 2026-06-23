<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;

class JobController extends Controller
{
 // function index(): Factory|View{      
    //}
  
  function index(){ 
     $jobs =Job::all();
    return view('job/index',data: ['jobs' => $jobs ,'Name' => 'Narjis']);
}  
   
}
    

