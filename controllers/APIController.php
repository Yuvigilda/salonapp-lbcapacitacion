<?php

namespace Controllers;

use Model\Cita;
use Model\CitaServicio;
use Model\Servicio;


class APIController{

    public static function index(){
        $servicios = Servicio::all();//paquteria

        echo json_encode($servicios);//carro repartidor
    }
    public static function guardar(){
        $cita = new Cita($_POST);

        //debuggear($cita);

       $resultado = $cita->guardar();
       $id = $resultado ['id'];
    


       $idServicios = explode(",",  $_POST['servicios']);

       foreach($idServicios as $idServicio){
        $args = [
            'citaId' => $id,
            'servicioId' => $idServicio
        ];
        $citaServiio = new CitaServicio($args);
        $citaServiio->guardar();
       };


       echo json_encode(['resultado' => $resultado]);//genera un 'resultado' : $resultado 
    }

    public static function eliminar(){
        if($_SERVER['REQUEST_METHOD'] ==='POST'){
           
            $id = $_POST['id'];
           
            $cita = Cita::find($id);
            $cita->eliminar();

            header('Location:' . $_SERVER['HTTP_REFERER']);//llegar a la misma pagina
        }
    }
  }
?>