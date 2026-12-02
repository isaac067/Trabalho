<?php

abstract class Among {

    //Atributos
    protected int $id;
    protected string $nomeSocial;
    protected string $task;

    //Métodos
    public abstract function getCor();
    public abstract function getNroDoc();
    public abstract function getTipo();

    public function __toString() {
        $dados = sprintf("%d|%s|%s|%s|%s|%s", 
                    $this->id, $this->getTipo(), $this->nomeSocial, 
                    $this->task, $this->getCor(), $this->getNroDoc());
        return $dados;
    }

    //GETs e SETs
    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getNomeSocial(): string
    {
        return $this->nomeSocial;
    }

    public function setNomeSocial(string $nomeSocial): self
    {
        $this->nomeSocial = $nomeSocial;

        return $this;
    }

    public function gettask(): string
    {
        return $this->task;
    }

    public function settask(string $tsk): self
    {
        $this->task = $tsk;

        return $this;
    }
}