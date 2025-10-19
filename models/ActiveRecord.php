<?php

namespace  Model;

class ActiveRecord
{

    protected static $db;
    protected static $tabla = '';
    protected static $columnasDB = [];
    protected static $alertas = [];
//crear metodos
    //esta funcion pide un parametro database
    public static function setDB($database)
    {
        self::$db = $database;
    } //
    //aqui se establecen las alertas 
    public static function setAlerta($tipo, $mensaje)
    {
        self::$alertas[$tipo][] = $mensaje; //array asociativo
    }
    //guardan alertas
    public static function getAlertas()
    {
        return self::$alertas;
    }
    //retornar alertas lo que esta mostrando
    public function validad()
    {
        static::$alertas = [];
        return static::$alertas;
    }

    public static function consultarSQL($query)
    {
        $resultado = self::$db->query($query);

        $array = [];
        while ($registro = $resultado->fetch_assoc()) {
            $array[] = static::crearObjeto($registro);
        }
        $resultado->free();
        return $array;
    }
    protected static function crearObjeto($registro) //metodo para poder crear
    {
        $objeto = new static;
        foreach ($registro as $key => $value) { //ejemplo key nombre , value lalo
            if (property_exists($objeto, $key)) { //objeto es activerecord
                $objeto->$key = $value;
            }
        }

        return $objeto;
    }
    //atributos
    public function atributos()
    {
        $atributos = [];
        foreach (static::$columnasDB as $columna) {
            if ($columna === 'id') continue;
            $atributos[$columna] = $this->$columna;
        }
        return $atributos;
    }
    public function sanitizarAtributos()
    {
        $atributos = $this->atributos();
        $sanitizado = [];
        foreach ($atributos as $key => $value) {
            $sanitizado[$key] = self::$db->real_escape_string( $value ?? '');
        }
        return $sanitizado;
    }
    public function sincronizar($args = []) //para actualizar datos 
    {
        foreach ($args as $key => $value) {
            if (property_exists($this, $key) && !is_null($value)) {
                $this->$key = $value;
            }
        }
    }
    public function guardar()
    {
        $resultado = '';
        if (!is_null($this->id)) { //si ya esxiste un id actualizal y en caso de que no crealo            //actualizar
            $resultado = $this->actualizar();
        } else {
            //crear
            $resultado = $this->crear();
        }
        return $resultado;
    }
    public function crear()
    {
        //sanitizar los datos 
        $atributos = $this->sanitizarAtributos();
        //insertar enla base de datos
        $query = "INSERT INTO " .  static::$tabla . " (";
        $query .= join(', ', array_keys($atributos));
        $query .= ") VALUES ('";
        $query .= join("', '", array_values($atributos));
        $query .= "')";

       
        $resultado = self::$db->query($query);

        return [
            'resultado' => $resultado,
            'id' => self::$db->insert_id //se almacena el id creado 
        ];
    }
    public function actualizar()
    {
        //Sanitizar los datos 
        $atributos = $this->sanitizarAtributos();

        $valores = [];
        foreach ($atributos as $key => $value) {
            $valores[] = "{$key}='{$value}'";
        }
        $query = "UPDATE " . static::$tabla . " SET ";
        $query .= join(', ', $valores);
        $query .= "WHERE id ='" .  self::$db->escape_string($this->id) . "'";
        $query .= "LIMIT 1";

        $resultado = self::$db->query($query);
        return $resultado;
    }
    public function eliminar(){
        //eliminar el registro deseado desde la vista
        $query = "DELETE FROM " . static::$tabla . " WHERE id = " . self::$db->escape_string($this->id) . " LIMIT 1";
        $resultado = self::$db->query($query);
       
        return $resultado;
    }
    public static function all(){
        $query = "SELECT  * FROM " . static::$tabla;
        $resultado = self::consultarSQL($query);
        return $resultado;  
    }

    public static function find($id)
    {
        $query = "SELECT * FROM " . static::$tabla . " WHERE id = {$id}";
        $resultado = self::consultarSQL($query);
        return array_shift($resultado);//devuelve el primer elemento del array
    }
    public static function get($limite){
        $query = "SELECT * FROM " . static::$tabla . " LIMIT " . $limite;
        $resultado = self::consultarSQL($query);
        return $resultado;
    }
    public static function where($columna, $valor){
        $query = "SELECT * FROM " . static::$tabla . " WHERE {$columna} = '{$valor}'";
        $resultado = self::consultarSQL($query);
        return array_shift($resultado);
    }
    public static function SQL($query){//toma una consulta o  una cueri para retonr un arreglo asosciativo de objetos
        $resultado = self::consultarSQL($query);
        return $resultado;
    }
}
