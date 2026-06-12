<?php

class humano {
    /*atributos*/
    public $vida = 100;

    /*metodos*/
    public function golpear(){
        return rand(5,20);
    }

     public function recibirataque($dano){
       $this->vida = $this->vida-$dano;
    }
      public function arma(){
        return rand(15,30);
    }
    public function curar(){
        return rand(5,25);
    }
    public function recibircura($curar){
       $this->vida = $this->vida+$curar;
    }


}