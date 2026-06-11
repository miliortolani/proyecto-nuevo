<?php

require_once 'usuario.php';

/*$usuario= new Usuario;
$usuario-> nombre="mili";
$usuario->dni ="43427608";
$usuario->edad=24;
$usuario->password="123";
$usuario->crear();
*/
/*$usuario= Usuario::obtenerporid(2);
//var_dump($usuario);
//$usuario->eliminar();
echo "<br>";
$usuario->nombre="tomi";
$usuario->dni="43427668";
$usuario->edad=25;
$usuario->password="1234";
//var_dump($usuario);
$usuario->actualizar();
*/
$usuarios= Usuario::obtenerTodos();
foreach ($usuarios as $usuario){
    echo $usuario->nombre . "<br>";
    echo $usuario->edad . "<br>";
}


//var_dump($usuarios);