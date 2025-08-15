<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\UsuariosAdmin;

class AdminLoginController extends Controller
{
    public function login(Request $request)
    {
        $ci = $request->input('ci');
        $password = $request->input('password');
        
        // Buscar admin en la base de datos
        $admin = UsuariosAdmin::where('CI', $ci)->first();
        
        if ($admin && $admin->CONTRASEÑA == $password) {
            Session::put('admin_ci', $admin->CI);
            Session::put('admin_nombre', $admin->NOMBRE);
            Session::put('admin_rol', $admin->ROL);
            
            return redirect()->route('admin.dashboard')
                   ->with('success', '¡Bienvenido ' . $admin->NOMBRE . '!');
        }
        
        return redirect()->route('admin.login')
               ->with('error', 'CI o contraseña incorrectos');
    }
    
    public function logout()
    {
        Session::forget('admin_ci');
        Session::forget('admin_nombre');
        Session::forget('admin_rol');
        
        return redirect()->route('admin.login')
               ->with('success', 'Sesión cerrada correctamente');
    }
}