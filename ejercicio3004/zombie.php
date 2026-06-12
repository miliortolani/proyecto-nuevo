<?php

class zombie {
    /*atributos*/
    public $vida = 100;
    
    /*metodos*/
    public function recibirgolpe($dano){
       $this->vida = $this->vida-$dano;
    }

     public function atacar(){
        return rand(5,20);
    }
    public function recibirarma($dano3){
       $this->vida = $this->vida-$dano3;
    }

    public function curar(){
        return rand(5,25);
    }
    public function recibircura($curar){
       $this->vida = $this->vida+$curar;
    }
}