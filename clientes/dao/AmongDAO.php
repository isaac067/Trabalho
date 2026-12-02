<?php

require_once("modelo/Among.php");
require_once("modelo/Tripulante.php");
require_once("modelo/Impostor.php");
require_once("util/Conexao.php");

class AmongDAO {

    public function inserir(Among $cliente) {
        //Persistir o objeto $cliente no banco de dados
        $sql = "INSERT INTO cliente 
                    (tipo, nome_social, email, 
                    nome_completo, cpf, razao_social, cnpj)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        if($cliente instanceof Tripulante) {
            $stm->execute(array(
                $cliente->getTipo(),
                $cliente->getNomeSocial(),
                $cliente->getTask(),
                $cliente->getCor(),
                $cliente->getobj(),
                null,
                null
            ));
        
        } else if($cliente instanceof Impostor) {
            $stm->execute(array(
                $cliente->getTipo(),
                $cliente->getNomeSocial(),
                $cliente->getTask(),
                null,
                null,
                $cliente->getRazaoSocial(),
                $cliente->getCnpj()
            ));
        }
            
    }

    public function listar() {
        $sql = "SELECT * FROM cliente";
        
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $clientes = $this->mapear($dados);
        return $clientes;
    }

    public function buscarPorId($idCliente) {
        $sql = "SELECT * FROM cliente where id =  $idCliente";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $clientes = $this->mapear($dados);
        
        if (empty($clientes)){
            return NULL;
        }

        else
            return $clientes[0];
        
    }

    public function excluir($idCliente){
        $sql = "DELETE FROM cliente where id = $idCliente";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
    }

    private function mapear(array $dados): array {
        $clientes = array();
    
        foreach($dados as $d) {
            $tipo = $d['tipo'];
            
            $cliente = null;
            if($tipo == "T") {
                $cliente = new Tripulante();
                $cliente->setCor($d["Cor"]);
                $cliente->setObj($d["Objetivo"]);
            } else if($tipo == "I") {
                $cliente = new Impostor();
                $cliente->setRazaoSocial($d["razao_social"]);
                $cliente->setCnpj($d["cnpj"]);
            } else
                continue;

            $cliente->setId($d["id"]);
            $cliente->setNomeSocial($d["nome_social"]);
            $cliente->setTask($d["task"]);

            array_push($clientes, $cliente);
        }

        return $clientes;        
    }

}