<?php

require_once("Among.php");

class Impostor extends Among {

    //Atributos
    private string $razaoSocial;
    private string $cnpj;

    //Métodos
    public function getCor() {
        return $this->razaoSocial;
    }

    public function getNroDoc() {
        return $this->cnpj;
    }

    public function getTipo() {
        return "I";
    }

    //GETs e SETs
    public function getRazaoSocial(): string
    {
        return $this->razaoSocial;
    }

    public function setRazaoSocial(string $razaoSocial): self
    {
        $this->razaoSocial = $razaoSocial;

        return $this;
    }

    public function getCnpj(): string
    {
        return $this->cnpj;
    }

    public function setCnpj(string $cnpj): self
    {
        $this->cnpj = $cnpj;

        return $this;
    }
    
}