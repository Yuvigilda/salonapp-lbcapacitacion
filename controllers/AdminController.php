<?php
namespace Controllers;

use Model\AdminCita;
use MVC\Router;

class AdminController{
    public static function index(Router $router){
       if(!isset($_SESSION)) {
        session_start();
       }
       isAdmin();

       $fecha = $_GET['fecha'] ?? date('Y-m-d');

       $fechas = explode('-',$fecha);//lo  que hace es tomar algun parametro lo que hace es buscar el seprador

       if(!checkdate($fechas[1],$fechas[2],$fechas[0])){//si el usuario intenta maniular la fecha envialo al 404
        header('Location: /404');
       }

       //consultar BBDD
       $consulta = "SELECT citas.id, citas.hora, CONCAT(usuarios.nombre, ' ' , usuarios.apellido) as cliente, ";
       $consulta .= "usuarios.email, usuarios.telefono, servicios.nombre as servicio, servicios.precio ";
       $consulta .= " FROM citas ";
       $consulta .= " LEFT JOIN usuarios ";
       $consulta .= " ON citas. usuarioId=usuarios.id ";
       $consulta .= " LEFT OUTER JOIN citasServicios ";
       $consulta .= " ON citasServicios.citaId=citas.id ";
       $consulta .= " LEFT OUTER JOIN servicios ";
       $consulta .= " ON servicios.id=citasServicios.servicioId ";
       $consulta .= " WHERE fecha = '{$fecha}' ";
    
       $citas = AdminCita::SQL($consulta);
       //debuggear($citas);

        $router->render('admin/index',[

            'nombre' => $_SESSION['nombre'],
            'citas' => $citas,
            'fecha' => $fecha
        ]);

    }
}