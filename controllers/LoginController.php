<?php

namespace Controllers;

use Clases\Email;
use Model\Usuario;
use MVC\Router;


class LoginController
{
    public static function login(Router $router)
    {
        $auth = new Usuario;

        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth = new Usuario($_POST);

            $alertas = $auth->ValidarLogin(); //es para que muestre las alertas en caso de no colocar  datos en el formulario



            if (empty($alertas)) {
                /**@var ?Usuario */ //esto es una directiva 
                $usuario = Usuario::where('email', $auth->email); //comprueba si  algo existe dentro de la db(comprobar el email ya esisten en la db)

                if ($usuario) {

                    if ($usuario->comprobarPasswordAndVerificado($auth->password)) {
                        if (!isset($_SESSION)) {
                            session_start();
                        }
                        //estoas son las llaves que lleve a citacontroller
                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre . " " . $usuario->apellido;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true; //para saber que el usuario esta logeado

                        if ($usuario->admin === "1") {
                            $_SESSION['admin'] = $usuario->admin ?? null;
                            header('Location: /admin');
                        } else {
                            header('Location: /cita');
                        }
                    } else {
                        Usuario::setAlerta('error', 'Usario no encontrado');
                    }
                }
            }
        }


        $alertas = Usuario::getAlertas();

        $router->render('auth/login', [
            'auth' => $auth,
            'alertas' => $alertas

        ]);
    }

    public static function logout()
    {
        if (!isset($_SESSION)) {
            session_start();
        }


        $_SESSION = [];

        header('Location: /');
    }

    public static function crear(Router $router)
    {
        $usuario =  new Usuario;
        $alertas = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario->sincronizar($_POST);
            $alertas = $usuario->validarNuevaCuenta(); //llenar alertas 

            if (empty($alertas)) {
                $resultado = $usuario->existeUsuario(); //¿existe usuario?

                if ($resultado->num_rows) {
                    $alertas = Usuario::getAlertas();
                } else {
                    $usuario->hashPassword();

                    $usuario->crearToken();

                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);

                    $email->enviarConfirmacion();

                    $resultado = $usuario->guardar();

                    if ($resultado) {
                        header('Location: /mensaje');
                    }
                }
            }
        }
        $router->render('auth/crear-cuenta', [
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }
    public static function mensaje(Router $router)
    {
        $router->render('auth/mensaje');
    }
    public static function confirmar(Router $router)
    {
        $alertas = [];

        $token = s($_GET['token']);

        /**@var ?Usuario*/

        $usuario = Usuario::where('token', $token);

        if (empty($usuario)) {
            Usuario::setAlerta('error', 'Token no valido');
        } else {
            $usuario->confirmado = '1'; //despues de  confirmar la cuenta 
            $usuario->token =  null;
            $usuario->guardar();

            $usuario->setAlerta('exito', 'Cuenta comprobada correctamente');
        }
        $alertas = Usuario::getAlertas();

        $router->render('auth/confirmar-cuenta', [
            'alertas' => $alertas
        ]);
    }
    public static function olvide(Router $router)
    {
        $alertas = [];
        //para renderizr la vista no es necesario tenrt el if 
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth = new Usuario($_POST);
            $alertas = $auth->validarEmail(); //validar el correo

            if (empty($alertas)) {
                /**@var ?Usuario*/
                $usuario = Usuario::where('email', $auth->email); //comprar el campo email es el mismo email 
                if ($usuario && $usuario->confirmado === "1") { //el  usuariodebe estar confirmado, en caso de que no lo hizo muestra el mensaje de error
                    $usuario->crearToken();
                    $usuario->guardar();

                    $email =  new Email($usuario->email, $usuario->nombre, $usuario->token);

                    $email->enviarInstrucciones();

                    Usuario::setAlerta('exito', 'Revisa tu email');
                } else {
                    Usuario::setAlerta('error', 'Usuario no existe o no esta confirmado');
                }
            }
        }
        $alertas = Usuario::getAlertas();
        $router->render('auth/olvide-password', [
            'alertas' => $alertas
        ]);
    }

    public static function recuperar(Router $router)
    {
        $alertas = [];

        $error = false;

        $token = s($_GET['token']);
        /**@var ?Usuario*/

        $usuario = Usuario::where('token', $token);

        if (empty($usuario)) {
            Usuario::setAlerta('error', 'Token no valido');

            $error =   true;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = new Usuario($_POST); //password que recibio el post
            $alertas = $password->validarPassword();

            if (empty($alertas)) {
                $usuario->password = null; //este es el password o campo del modelo de usuario  que viene de la db
                $usuario->password = $password->password; //es para acceder al campo password
                $usuario->hashPassword();

                $resultado = $usuario->guardar();

                if ($resultado) {
                    header('Location: /');
                }
            }
        }
        $alertas =  Usuario::getAlertas();

        $router->render('auth/recuperar-password', [
            'alertas' => $alertas,
            'error' => $error
        ]);
    }
}
