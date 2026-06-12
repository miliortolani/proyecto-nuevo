<?php

/*function bienvenida($usuario = 'Invitado') {
    echo "Bienvenido $usuario";
}
bienvenida();*/

/*function bienvenida($usuario = 'Invitado') {
    return "Bienvenido $usuario";
}
echo bienvenida();
$saludo= bienvenida();
echo $saludo;*/


/*declare(strict_types=1);
function bienvenida(string $usuario = 'Invitado') : string {
    return "Bienvenido $usuario";
}
echo bienvenida('Mili');*/

/*declare(strict_types=1);
function multiplicacion(int $num1, int $num2) : int {
    return $num1*$num2;
}
echo multiplicacion(1,2);*/

/*function potencia($base, $exp) {
    return $base**$exp;  /*sqrt() para raiz*/
/*}
echo potencia(3,2); */

/*function potencia($base, $exp) {
 for ($i=0; $i<$exp; $i++) {
    $resultado = $resultado * $base;
 }
}
return $resutaldo;*/

/*function sumar(... $numeros) {
    $resultado = 0;
    foreach ($numeros as $numero) {
        $resultado += $numero;
    }
    return $resultado;
}
echo sumar(1,2,3,4,5);*/

/*$varGlobal= "hola";
echo $varGlobal;
function mifuncion2(){
    global $varGlobal; /*para usar la variable global dentro de la funcion*/
   /* $GLOBALS['varGlobal']= "hola desde funcion";*/ /*otra forma de usar la variable global dentro de la funcion*/
   /* $varGlobal= "hola desde funcion";
}
mifuncion2();
echo $varGlobal;
*/

/*variable superglobal*/
/*$_SERVER["SERVER_NAME"];
$_RESQUET["nombre"];
$_POST["nombre"];
$_GET["nombre"];
$_FILES["archivo"];
$_ENV["NAME"];
$_COOKIE["nombre"];
$_SESSION["nombre"];*/

function test(){
    static $a=0;
    echo $a++;
}
test();
test();
test();

?>
