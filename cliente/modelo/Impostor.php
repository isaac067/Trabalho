<?php

require_once("Among.php");

class Impostor extends Among {

    //Atributos
    private string $taskFalsa;
    private string $obj;
    private string $cor;

    //Métodos

    public function getCor() {
        return $this->taskFalsa;
    }

    public function getNroDoc() {
        return $this->obj;
    }

    public function getTipo() {
        return "I";
    }

    //GETs e SETs
    public function gettaskFalsa(): string
    {
        return $this->taskFalsa;
    }

    public function settaskFalsa(string $taskFalsa): self
    {
        $this->taskFalsa = $taskFalsa;

        return $this;
    }

    public function getobj(): string
    {
        return $this->obj;
    }

    public function setobj(string $obj): self
    {
        $this->obj = $obj;

        return $this;
    }

    /**
     * Get the value of cor
     */
    public function getkor(): string
    {
        return $this->cor;
    }

    /**
     * Set the value of cor
     */
    public function setCor(string $cor): self
    {
        $this->cor = $cor;

        return $this;
    }
}