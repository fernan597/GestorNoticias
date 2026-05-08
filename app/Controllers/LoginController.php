<?php

namespace App\Controllers;

use App\Models\usuarioModel;
use App\Models\rolesModel;

class LoginController extends BaseController
{
    

   

    public function login(): string
    {
        return view('login');
    }

    public function loginGuarda(){

        $userModel = new usuarioModel();

        $email = $_POST['email'];
        $password = $_POST['password'];

        $usuario = $userModel->where('email', $email)->first();

        if ($usuario ){
            if(password_verify($password, $usuario['contraseña'])) {
                echo 'usuario encontrado';
                $usuario['isLoggedIn'] = true;
            $this->session->set($usuario);
            return redirect()->route('inicio');
            }else{
                 $error = 'Contraseña incorrecta ';
                return view('login', ['error' => $error]);
            }     
        }else{
            $error = 'Usuario no encontrado ';
            return view('login', ['error' => $error]);
        }
        

    }

    public function registro(){

        return view('registro');
    }

    public function guardarRegistro(){

    $userModel = new usuarioModel();
    $rolModel = new rolesModel();

    $email = $_POST['email'];
    $contraseña = trim($_POST['password']);
    $nombre = trim($_POST['nombre']);
    if(isset($_POST['rol1'])) $rol1 = $_POST['rol1'];
    if(isset($_POST['rol2'])) $rol2 = $_POST['rol2']; 

    $resultado = $userModel->where('email', $email)->first();

       if($resultado){
            $error = 'este usuario ya existe';
            return view('registro', ['error'=> $error]);
            
        }elseif(!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u", $nombre)){
            $errorNombre = 'El nombre solo puede contener letras';

                return view('registro', [
                    'errorNombre' => $errorNombre
                ]);
        }elseif(!isset($rol1) && !isset($rol2)){
            $errorRol = 'Seleccione su rol';
        
            return view('registro', ['errorRol'=> $errorRol]);
        
        }
             $passwordHash = password_hash($contraseña, PASSWORD_DEFAULT);

            $usuario = [
                'nombre' => $nombre,
                'email' => $email,
                'contraseña' =>  $passwordHash,
            ];

            $userModel->insert($usuario);

            $id = $userModel->findID($email);
            if(isset($rol1))$rolModel->insertar($id['id_usuario'], $rol1);
            if(isset($rol2))$rolModel->insertar($id['id_usuario'], $rol2);

            return view('login');
    


    }

}
