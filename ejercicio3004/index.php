<?php

require_once 'humano.php';
require_once 'zombie.php';

$humano= new humano;
$zombie= new zombie;

while ($humano->vida >0 && $zombie->vida>0){

$quienarranca=rand(0,1);
if ($quienarranca==1){
$dano= $humano->golpear();
echo "golpe humano $dano <br>";
echo "vida zombie sin golpe".$zombie->vida."<br>";
$zombie->recibirgolpe($dano);
echo "vida del zombie con dano". $zombie->vida."<br>";
}else{
$dano2= $zombie->atacar();
echo "ataque zombie $dano2 <br>";
echo "vida humano sin ataque".$humano->vida."<br>"; 
$humano->recibirataque($dano2);
echo "vida del humano con ataque". $humano->vida ."<br>";
}

$dano3= $humano->arma();
echo "golpe de humano con arma $dano3 <br>";
echo "vida zombie sin golpe".$zombie->vida."<br>";
$zombie->recibirarma($dano3);
echo "vida del zombie con dano de arma". $zombie->vida."<br>";

$curar= $humano->curar();
echo "vida a sanar humano $curar <br>";
echo "vida del humano antes de curarse". $humano->vida."<br>";
$humano->recibircura($curar);
echo "nueva vida humano". $humano->vida."<br>";

$curar= $zombie->curar();
echo "vida a sanar zombie $curar <br>";
echo "vida del zombie antes de curarse". $zombie->vida."<br>";
$zombie->recibircura($curar);
echo "nueva vida zombie". $zombie->vida."<br>";

}



/*var_dump($humano);
var_dump($zombie);*/