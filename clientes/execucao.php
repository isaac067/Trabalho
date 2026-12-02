<?php

/*
//Testar a conexão com o banco de dados
require_once("util/Conexao.php");

$conexao = Conexao::getConexao();
print_r($conexao);
exit;
*/

require_once("modelo/Among.php");
require_once("dao/AmongDAO.php");

$clienteDAO = new AmongDAO();

do {
    echo "\n\n===ඞCADASTRO DE AMONG USඞ====\n";
    echo "1- Inserir Tripulantes\n";
    echo "2- Inserir Impostor\n";
    echo "3- Listar Todos\n";
    echo "4- Buscar Tripulação Inteira\n";
    echo "5- Expulsar da Nave\n";
    echo "0- End Game\n";

    $opcao = readline("Informe a opção: ");

    switch($opcao) {
        case 1:
            //Inserir
            $tripulante = new Tripulante();
            $tripulante->setCor(readline("Informe a Cor do Among: "));
            $tripulante->setNomeSocial(readline("Informe o Nome do Among: "));
            $tripulante->setObj(readline("Informe seu objetivo: "));
            $tripulante->setTask(readline("Informe suas task: "));

            $clienteDAO->inserir($tripulante);            
            break;

        case 2:
            $impostor = new Impostor();
            $impostor->setRazaoSocial(readline("Informe a Cor do Among: "));
            $impostor->setNomeSocial(readline("Informe o Nome do Among: "));
            $impostor->setCnpj(readline("Informe seu objetivo: "));
            $impostor->setTask(readline("Informe sua task falsa: "));

            $clienteDAO->inserir($impostor);
            break;

        case 3:
            //Listar
            $clientes = $clienteDAO->listar();
            foreach($clientes as $c) {
                echo $c . "\n";
            }
            
            break;

        case 4:
            //Buscar
            $id = readline("Qual Among deseja buscar: ");
            $cliente = $clienteDAO->buscarPorId($id);

            if($cliente != null)
                echo $cliente . "\n";
            else
                echo "Among não encontrado  \n";

            break;

           case 5:
            //Excluir
            $id = readline("Qual o ID do Among: ");
            $cliente = $clienteDAO->buscarPorId($id);

            if($cliente != null){
               $Among = $clienteDAO->excluir($id);
               echo "Among expulso com sucesso\n";
            }
            else
                echo "Among não encontrado\n";
            
            break;

        case 0:
            echo "Fim de Jogo!\n";
            break;

        default:
            echo "Opção inválida!\n";

    }


} while($opcao != 0);