<?php 

/*
$x = 1;

while ($x <= 10){
    echo "$x\n";
    $x += 1;
}

---

$num = 5;

for ($x = 1; $x <= 10; $x++){
    echo "$num x $x = " . ($num * $x) . "\n";
}

---

$x = 11;

if ($x%2 == 0){

while ($x >= 1) {
    echo "$x\n";
    $x -= 2;
}

    } if ($x%2 == 1){
     $x++;
}while ($x >= 1) {
    echo "$x\n";
    $x -= 2;
  
    }

---

$x = readline("Insira um número para começar: ");
$contador = 0;
$acumulador = 0;

$final = readline("Insira um número para parar: ");

// Imprime pares de x até 10
while ($x <= $final) {
    echo "$x\n";
    $contador++;
    $acumulador += $x;
    $x += 1;
}

$media = $acumulador / $contador;

echo "Existem $contador números pares\n";
echo "Soma dos pares: $acumulador\n";
echo "a media dos numeros é:" . ($acumulador / $contador) . "\n";

---

$quantidade = readline("Insira uma quantidade de notas: ");
$acumulador = 0;
$contador = 0; 

while ($contador < $quantidade) {
$nota = readline("Insira a nota do aluno: ");
$acumulador += $nota;
$contador++;
}

$media = $acumulador / $quantidade;

echo "A media do aluno é: $media";

---

$media = 0;
$acumulador = 0;
$contador = 0;
$nota = 0;

while (true) {
    echo "\n----- MENU -----\n";
    echo str_repeat("(｀・ω・´)”", 3) . " MENU " . str_repeat("(｀・ω・´)”", 3) ."\n";
    echo "Opção 1: cadastrar nota\n";
    echo "Opção 2: media\n";
    echo "Opção 3: sair\n";
    echo "Escolha uma opção: ";

    $op = readline("");

    if ($op == 1) {
        $quantidade = readline("Insira uma quantidade de notas: ");
        while ($contador < $quantidade) {
        $nota = readline("Insira a nota: ");
        $acumulador += $nota;
        $contador++;
        }
    }else if ($op == 2) {

       if($contador > 0) {$media = $acumulador / $quantidade;
        echo "A media do aluno é: $media\n";
       }
    } else if ($op == 3){
        echo "Saindo...\n";
        break;
    }else {
        echo "Opção inválida. Tente novamente.\n";
    }
}


$quantidade = readline("Insira uma quantidade de notas: ");
$media = 0;
$acumulador = 0;
$notas = [];

for ($contador = 0; $contador < $quantidade; $contador++){
    $nota = readline("Insira a nota do aluno: ");
    $notas[] = $nota;
    $acumulador += $nota;
}

echo "\nNotas inseridas:\n";
for ($i = 0; $i < count($notas); $i++) {
    echo "Nota " . ($i + 1) . ": " . $notas[$i] . "\n";
}

$media = $acumulador / $contador;

echo "soma de todas as notas - $acumulador\n";
echo "Media de todas as notas - $media";

*/

$x = 11;

while ($x >= 1) {
if ($x%2 == 0){
    echo "$x\n";
}
$x --;
}

?>