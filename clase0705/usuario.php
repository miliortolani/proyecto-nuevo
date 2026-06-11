<?php
require_once 'Conexion.php';
 class Usuario extends Conexion{

 public $id, $nombre, $dni, $edad, $password;

public function crear(){
    $this->conectar();
    $preparacion = mysqli_prepare($this->conexion, "INSERT INTO `usuarios` (`id`, `nombre`,`dni`,`edad`,`password`) VALUES (?,?,?,?)");
$preparacion->bind_param("ssis",$this->nombre, $this->dni,$this->edad,$this->password);
$preparacion->execute();
}



//DELETE FORM usuarios WHERE `usuarios`, `id`, =9
public function eliminar (){
 $this->conectar();
$prepracion= mysqli_prepare($this->conexion, "DELETE FROM `usuario` WHERE `id` = ?"); //sacar de mysqli//
$preparacion-> bind_paran("i", $this->id);
$preparacion->execute();
}

public static function obtenerporid($id){
    $conecionAMysql= new Conexion();
    $conecionAMysql->conectar();
    $preparacion= mysqli_prepare($conecionAMysql->conexion, "SELECT * FROM `usuario` WHERE `id` = ?"); //sacar de mysqli//
    $preparacion-> bind_paran("i", $id);
    $preparacion->execute();
    $resultadodelabusqueda= $preparacion->get_result();
    return $resultadodelabusqueda->fetch_field(Usuario::class);
}

public function actualizar(){
    $this->conectar();
    $preparacion = mysqli_prepare($this->conexion, "UPDATE usuario SET nombre = ?, dni = ?, edad=? , password=? WHERE id = ?");
    $preparacion->bind_param("sissi",$this->nombre, $this->nombre,$this->dni,$this->edad, $this->password, $this->id);
    $preparacion->execute();
}
 }

 public static function obtenerTodos(){
    $conecionAMysql= new Conexion();
    $conecionAMysql->conectar();
    $preparacion= mysqli_prepare($conecionAMysql->conexion, "SELECT * FROM `usuario`"); //sacar de mysqli//
    $preparacion->execute();
    $resultadodelabusqueda= $preparacion->get_result();

    $usuarios= [];
    while ($usuario= $resultadodelabusqueda->fetch_object(Usuario::class)){
        array_push($usuarios, $usuario);
    }
    return $usuarios;
 }