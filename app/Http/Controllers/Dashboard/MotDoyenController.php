<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MotDoyenController extends Controller
{
    //
    public function index() 
    {
        $parlonsEcos = [];
        return view('mot-du-doyen.index', compact('parlonsEcos'));
    }
}
