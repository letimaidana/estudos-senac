<?php
require_once 'db.php';

function cadastrarUsuario()
{
    echo "Informe os dados\n";
    $dados[]=readline("Informe o Login:\n");
    $dados[]=sha1(readline("Informe o Senha:\n"));
    $dados[]=readline("Informe o Nome:\n");
    $dados[]=readline("Informe o Email:\n");
    $dados[]=readline("Informe o Função:\n");
    $query = "INSERT INTO usuario (login,senha,nome,email,funcao) values (?,?,?,?,?)";
    $db = conectar();
    inserir($db,$query,$dados);
    desconectar($db);
}

function listarTodosUsuarios()
{
    $query =  "SELECT * FROM usuario";
    $db = conectar();
    $listaUsuarios = buscar($db,$query);
    desconectar($db);
    echo "NOME| E-MAIL|FUNÇÃO |\n";
    foreach($listaUsuarios as $usuario){
        // echo "| $usuario[3] | $usuario[4] | $usuario[5] |\n";
         echo "|". $usuario['nome'] ."|". $usuario['email'] . "| ". $usuario['funcao'] ."|\n";
    }
}
function editarUsuario(){
    echo "Qual usuário deseja alterar?\n";
    $login = readline("Informe o login:");
    $usuario = buscarPorLogin($login);
    for($i=1;$i<count($usuario);$i++){
        echo "[$usuario[$i]]";
        $valor = readline(">");
        if (!$valor==""){
            $usuario[$i] = $valor;
        }
        $valores[] = $usuario[$i]; 
    }
    $valores[] = $usuario[0];
    print_r($valores);
    $db = conectar();
    $query = "UPDATE usuario SET login=?,senha=?,nome=?,email=?,funcao=? where id=?";
    editar($db,$query,$valores);
    desconectar($db);
}


function excluirUsuario(){
    echo "Qual usuário deseja excluir?\n";
    $login[] = readline("Informe o login:");
    $query = "DELETE FROM usuario WHERE login=?";
    $db = conectar();
    $result = excluir($db,$query,$login);
    desconectar($db);
    if($result){
        echo "Usuario excluido com sucesso";
    }else{
        echo "Erro ao excluir";
    }

}






function buscarPorLogin($valor)
{
    $query = "SELECT * FROM USUARIO WHERE login=?";
    $db = conectar();
    $usuario = buscarUnico($db,$query,array($valor));
    desconectar($db);
    if(!$usuario){
        echo "Login Não encontrado!";
        return 0;
    }
    return $usuario;

}