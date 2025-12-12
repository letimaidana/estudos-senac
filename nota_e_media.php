<?php

$contador = 0;
$media = 0;
$nota = 0;

do {
    $media += $nota;
    $contador ++;
    $nota = readline("Informe a nota: ");

}while($nota >= 0);
    echo "A media é" . $media/($contador -1);

?>