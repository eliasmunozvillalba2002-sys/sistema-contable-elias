<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuarios; // tu modelo (ajusta si tu modelo es User o distinto)

/*Este es un controlador que se llama UsuarioControlado
que se creó con el comando: php artisan mak
e:controller UserController */
class UsuarioControlador extends Controller
{
    public function abrirInterfaxLogin()
    {
        return view('index');
    }

    public function abrirInterfaxPanel()
    {
        

        // puedes pasar datos a la vista del panel si quieres
        return view('panel', [
            'usuario' => session('usuario'),
            'clave' => session('clave'),
            'rol' => session('rol') 
        ]);
    }

    public function validarLogin(Request $request)
    {
        $usuario = $request->usuario;
        $clave = $request->clave;

        $datosModelo =
        Usuarios::where('usuario', $usuario)
        ->where('clave', $clave)->first();

        if ($datosModelo) {
            session ([
            'usuario' => $datosModelo->usuario,
            'clave' =>$datosModelo->clave,
            'rol' =>$datosModelo->rol
            ]);

            return
            redirect()->route('IrPanel');
        }
        else {
            return back()->withErrors([
                'login' => 'usuario o clave incorrecta',
            ])->withInput();
        }


    }       
   
    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/');
    }
}

