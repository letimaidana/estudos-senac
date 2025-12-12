<?php

//dados da conexao
$host = 'localhost';
$username='root';
$password='';
$db='projeto';
$conexao = mysqli_connect($host,$username,$password,$db);
if(!$conexao){
    die('Não foi possivel conectar');
}
$sql = "select * from pessoa";

$resultado = mysqli_query($conexao, $sql) or die("Não foi possível executar");

if(mysqli_num_rows($resultado)>0){
    $registros = mysqli_fetch_all($resultado);
}
foreach($registros as $value){
    print_r($value);
}


mysqli_close($conexao);

?>