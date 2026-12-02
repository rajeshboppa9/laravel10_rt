<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{

    public function __construct(){

        $this->middleware('IpCheck')->only('index');
    }

    public function index(){
        return "User List";
        // return view('user.index');
    }
}
