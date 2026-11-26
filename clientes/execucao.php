<?php

/*
//Testar a conexão com o banco de dados
require_once("util/Conexao.php");

$conexao = Conexao::getConexao();
print_r($conexao);
exit;
*/

require_once("modelo/tripulante.php");
require_once("dao/ClienteDAO.php");

$clienteDAO = new ClienteDAO();

do {
    echo "\n\n---CADASTRO DE AMONG US----\n";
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
            $tripulante->setNomeCompleto(readline("Informe a Cor do Among: "));
            $tripulante->setNomeSocial(readline("Informe o Nome do Among: "));
            $tripulante->setCpf(readline("Informe seu objetivo: "));
            $tripulante->setEmail(readline("Informe suas tasks: "));

            $clienteDAO->inserir($tripulante);            
            break;

        case 2:
            $clientePJ = new ClientePJ();
            $clientePJ->setRazaoSocial(readline("Informe a razão social: "));
            $clientePJ->setNomeSocial(readline("Informe o nome social: "));
            $clientePJ->setCnpj(readline("Informe o CNPJ: "));
            $clientePJ->setEmail(readline("Informe o e-mail: "));

            $clienteDAO->inserir($clientePJ);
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
            $id = readline("Qual ID deseja buscar: ");
            $cliente = $clienteDAO->buscarPorId($id);

            if($cliente != null)
                echo $cliente . "\n";
            else
                echo "Cliente não encontrado  \n";

            break;

           case 5:
            //Excluir
            $id = readline("Qual o ID do Cliente: ");
            $cliente = $clienteDAO->buscarPorId($id);

            if($cliente != null){
               $cliente = $clienteDAO->excluir($id);
               echo "Cliente excluido com sucesso\n";
            }
            else
                echo "Cliente não encontrado\n";
            
            break;

        case 0:
            echo "Programa encerrado!\n";
            break;

        default:
            echo "Opção inválida!\n";

    }


} while($opcao != 0);