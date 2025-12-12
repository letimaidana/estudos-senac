<?php

$lado1 = readline("Insira o lado 1 do triangulo: ");
$lado2 = readline("Insira o lado 2 do triangulo: ");
$lado3 = readline("Insira o lado 3 do triangulo: ");

if ($lado1 >0 && $lado2 >0 && $lado3 >0) {

    if ($lado1 < $lado2 + $lado3 &&
        $lado2 < $lado1 + $lado3 && 
        $lado3 < $lado1 + $lado2){

    if ($lado1 == $lado2 && $lado1 == $lado3){
            echo "Esse triangulo é Equilatero\n";
    } 
    else if ($lado1 != $lado2 && $lado1 != $lado3 && $lado2 != $lado3){
        echo "Esse triangulo é Escaleno\n"; 
    } else {
        echo "Esse triangulo é Isósceles\n";
    }

} else {
    echo "Os valores não formam um triangulo valido\n";
}

} else {
    echo "Os valores devem ser maiores que 0\n";
}

?>