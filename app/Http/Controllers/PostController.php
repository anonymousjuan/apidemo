<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    //
    public function index(){
        return 'index';
    }

    public function send(){
        return 'send';
    }
    
    public function show(string $id){
        return 'show'.$id;
    }
}
