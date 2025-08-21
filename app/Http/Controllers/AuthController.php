<?php

namespace App\Http\Controllers;

use App\Models\User;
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
        $username  = $request->input('text_username');
        $password  = $request->input('text_password');

        // check if user exists
        $user = User::where('username', $username )->where('deleted_at', NULL)->first();

        if(!$user){
            return redirect()->back()->withInput()->with('loginError', 'Usuário ou senha inconrretos');
        }

        // check if passwaord is corret
        if(!password_verify($password, $user->password)){
            return redirect()->back()->withInput()->with('loginError', 'Usuário ou senha inconrretos');
        }

        // upadate last login
        $user->last_login = date('Y-m-d H:i:s');
        $user->save();

        // login user
        session([
            'user' => [
                'id' => $user->id,
                'username' => $user->password
            ]
        ]);

        return redirect()->to('/');
    }

    public function logout()
    {
        // logout from the aplication
        session()->forget('user');
        return redirect()->to('/login');
    }
}
