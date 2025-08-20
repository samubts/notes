<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginSubmit(Request $request)
    {
        // form validation
        $request->validate(
            // rules
            [
                'text_username' => 'required|email',
                'text_password' => 'required|min:6|max:16'
            ],
            // error messages
            [
                'text_username.required' => 'Usuário não informado',
                'text_username.email' => 'O usuário deve ser um e-mail válido',
                'text_password.required' => 'Senha não informada',
                'text_password.min' => 'O senha deve conter pelo menos :min caracteres',
                'text_password.max' => 'O senha não deve conter mais que :max caracteres',
            ]
        );
        $user_name = $request->input('text_username');
        $user_password = $request->input('text_password');

        try {
            DB::connection()->getPdo();
            echo 'Connection is OK!';
        } catch (\PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }

    public function logout()
    {
        echo 'logout';
    }
}
