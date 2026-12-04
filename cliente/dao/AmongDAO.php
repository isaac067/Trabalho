<?php

require_once("modelo/Among.php");
require_once("modelo/Tripulante.php");
require_once("modelo/Impostor.php");
require_once("util/Conexao.php");

class AmongDAO {

    public function inserir(Among $among) {
        //Persistir o objeto $among no banco de dados
        $sql = "INSERT INTO among 
                    (tipo, nome, cor, 
                    task, objetivo)
                VALUES (?, ?, ?, ?, ?)";
        
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        if($among instanceof Tripulante) {
            $stm->execute(array(
                $among->getTipo(),
                $among->getNomeSocial(),
                $among->getTask(),
                $among->getCor(),
                $among->getobj(),
                
            ));
        
        } else if($among instanceof Impostor) {
            $stm->execute(array(
                $among->getTipo(),
                $among->getNomeSocial(),
                $among->getTask(),
                null,
                null,
                
            ));
        }
            
    }

    public function listar() {
        $sql = "SELECT * FROM among";
        
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $amongus = $this->mapear($dados);
        return $amongus;
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM among where id =  $id";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $amongus = $this->mapear($dados);
        
        if (empty($amongus)){
            return NULL;
        }

        else
            return $amongus[0];
        
    }

    public function excluir($id){
        $sql = "DELETE FROM among where id = $id";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
    }

    private function mapear(array $dados): array {
        $amongus = array();
    
        foreach($dados as $d) {
            $tipo = $d['tipo'];
            
            $among = null;
            if($tipo == "T") {
                $among = new Tripulante();
                $among->setCor($d["cor"]);
                $among->setobj($d["objetivo"]);
            } else if($tipo == "I") {
                $among = new Impostor();
                $among->settaskFalsa($d["task_falsa"]);
                $among->setobj($d["objetivo"]);
            } else
                continue;

            $among->setId($d["id"]);
            $among->setNomeSocial($d["nome"]);
            $among->setTask($d["task"]);

            array_push($amongus, $among);
        }

        return $amongus;        
    }

}