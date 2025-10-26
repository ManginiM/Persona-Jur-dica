<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimpleAuthController extends Controller
{
    public function showLogin()
    {
        return view('simple_login');
    }

    public function login(Request $r)
    {
        $r->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ]);

        $users = array_map('trim', explode(',', env('SIMPLE_AUTH_USERS', '')));
        $pass   = env('SIMPLE_AUTH_PASSWORD', '');

        if (in_array($r->input('name'), $users) && $r->input('password') === $pass) {
            // guardar en sesión
            $r->session()->put('simple_user', $r->input('name'));
            return redirect('/preguntas');
        }

        return back()->withErrors(['Credenciales inválidas.']);
    }

    public function logout(Request $r)
    {
        $r->session()->forget('simple_user');
        return redirect()->route('simple.login');
    }
}
