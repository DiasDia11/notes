<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(){
        return view('login');
    }

    public function logout(){
        return ;
    }

    public function loginSubmit(Request $request){

        // form validation
        $request->validate(
            [
                'text_username' => 'required|email',
                'text_password' => 'required|min:7|max:16'
            ],
            // error messages
            [
                'text_username.required' => 'O username é obrigatório',
                'text_username.email' => 'Username deve ser um email válido',
                'text_password.required' => 'A senha é obrigatória',
                'text_password.min' => 'A senha deve ter pelo menos :min caracteres',
                'text_password.max' => 'A senha deve ter no máximo :max caracteres',
            ]
        );

        // get user input
        $username = $request->input('text_username');
        $password = $request->input('text_password');

        // get all the users from the database
        // $users = User::all()->toArray();

        // as an object instance of the models class

        $userModel = new User();
        $users = $userModel->all()->toArray();
        echo '<pre>';
        print_r($users);

    }

}
