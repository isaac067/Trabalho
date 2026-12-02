<?php

require_once("Among.php");

class Tripulante extends Among {

    //Atributos
    private string $cor;
    private string $obj;

    //Métodos 
    public function getCor() {
        return $this->cor;
    }

    public function getNroDoc() {
        return $this->obj;
    }

    public function getTipo() {
        return "T";
    }

    //GETs e SETs
    public function getCo(): string
    {
        return $this->cor;
    }

    public function setCor(string $coloracao): self
    {
        $this->cor = $coloracao;

        return $this;
    }

    public function getobj(): string
    {
        return $this->obj;
    }

    public function setobj(string $objt): self
    {
        $this->obj = $objt;

        return $this;
    }
}