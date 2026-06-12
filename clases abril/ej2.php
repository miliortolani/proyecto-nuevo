<?php

$numeros= [];

for ($i=1; $i <=50 ; $i++) { 
    $numeros [] = rand (1,50);
   /* echo $numeros ;*/
    /*var_dump($numeros); me muestra dentro del array*/
    /* o tab puede ser array_push($numeros, rand(1,30)); */
}
foreach ($numeros as $key => $numero) {
    if ($numero ==5) {
        echo "el nro 5 se encontro en el array en la posicion $key ";
    }
}
/*foreach(array