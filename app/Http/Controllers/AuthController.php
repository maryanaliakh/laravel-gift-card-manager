<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function getRegisterPage()
    {
        return view('auth.register');
    }

    public function getLoginPage()
    {
        return view('auth.login');
    }

    public function signUp(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                Password::min(8)
                    ->letters()
                    ->numbers()
                    ->symbols(),
            ],
            'confirm_password' => 'required|same:password',
        ]);

        $password = $request->input("password");

        $new_user = new User();
        $new_user->email = $request->input("email");
        $new_user->password = password_hash($password, PASSWORD_BCRYPT);
        $new_user->save();

        return redirect()->route('login');
    }

    public function signIn(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        if(auth()->attempt(['email' => $email, 'password' => $password], true)){
            return redirect(route('cards'));
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ]);
    }

    public function logout()
    {
        auth()->logout();
        return redirect(route('login'));
    }
}
