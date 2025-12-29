<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //
    public function index()
    {
        return view('auth.login');
    }
    
    public function store(Request $request)
    {
        //Validación
        $credentials = $request->validate([
            'email' => 'required|email|max:60',
            'password' => 'required|min:6',
        ]);

        //Intentar autenticar
        if (!auth()->attempt($credentials, $request->boolean('remember'))) {
            return back()->with('mensaje', 'Credenciales incorrectas');
        }

        // seguridad contra fijación de sesión 
        $request->session()->regenerate();
        
        //Redireccionar
        return redirect()->route('posts.index', ['user' => auth()->user()->username]);
    }

        public function logout(Request $request)
        {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/');
        }    
}
