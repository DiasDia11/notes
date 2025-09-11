<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index(){
        echo "Dentro do app";
    }

    public function newNote(){
        echo "Note created";
    }
}
