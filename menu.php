<?php 

require 'usuario.php';
require 'produto.php';

function exibeMenu()
{
    echo "===================================\n";
    echo "Informe a opção desejada\n";
    echo "1 - Cadastrar usuário\n";
    echo "2 - Listar usuários\n";
    echo "3 - Editar usuário\n";
    echo "4 - Excluir usuário\n";
    echo "5 - Cadastrar produto\n";
    echo "===================================\n";
    $op = readline("Informe uma opção: ");
    return $op;
}

function processaOpcao($op)
{
    switch($op){
        case 1: cadastrarUsuario();
        break;
        case 2: listarTodosUsuarios();
        break;
        case 3:editarUsuario();
        break;
        case 4:excluirUsuario();
        break;
    }
}