<?php

include_once 'persona.php';

$persona= new $persona;
$persona->nombre="mili";
$persona->setearedad(32);
$persona2= new $persona2;
$persona2->nombre="esme";
$persona2->setearedad(20);
var_dump($persona);
var_dump($persona2);