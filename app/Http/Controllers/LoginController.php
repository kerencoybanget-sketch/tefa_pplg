<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        if (
            $request->username == 'admin' &&
            $request->password == '123'
        ) {
            session(['login' => true]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Username atau Password salah');
    }

    public function logout()
    {
        session()->forget('login');

        return redirect('/login');
    }
}