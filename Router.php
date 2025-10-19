<?php

namespace MVC;

class Router
{
    public array $getRutas = [];
    public array $postRutas = [];

    public function get(string $url, $fn)
    {//genera un arreglo asociativo
        $this->getRutas[$url] = $fn;
    }
    public function post(string $url, $fn)
    {
        $this->postRutas[$url] = $fn;
    }
    public function comprobarRutas()
    {

        if(!isset($_SESSION)){
            session_start();
        }
//almacena la ruta en la que se encutra actualemente  en caso de no hay nada lleva a ruta inicio
        // $currentUrl =($_SERVER["PATH_INFO"] '?') ?? '/';
        $currentUrl = strtok($_SERVER["REQUEST_URI"], '?') ?? '/';
        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'GET') {
            $fn = $this->getRutas[$currentUrl] ?? null;
        } else {
            $fn = $this->postRutas[$currentUrl] ?? null;
        }
        if ($fn) {
            //llamar la funcion
            call_user_func($fn, $this);
        } else {
            //si no hay ruta redireccionar a 404
            header('Location: /404');
        }
    }

    public function render($view, $datos = [])
    {
        foreach ($datos as $key => $value) {
            $$key = $value;
        }
        ob_start();
        include_once __DIR__ . "/views/$view.php";
        $contenido = ob_get_clean();

        include_once __DIR__ . "/views/layout.php";
    }
}
