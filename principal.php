<?php
require 'menu.php';

for ($i=0; $i < 10 ; $i++) { 
    # code...
    $opcao = exibeMenu();
    processaOpcao($opcao);
}





$produtos = [['Arroz'=>10],["Feijão"=>5]];

























function somar($a, $b){
    return $a+$b;
}

function somar_ref($a,$b,&$res){
    $res = $a + $b;
}

// echo "Parametro".somar(1,1)."\n";

somar_ref(1,2,$result);
// echo "referencia".$result;

function fatorial($valor)
{
    if($valor == 0){
        return 1;
    }
    return $valor * fatorial($valor -1);
    
}
//print_r( str_split("Passado com parametro de separacao 2",2));
//print_r( str_split("Passado sem parametro de separacao"));

?>