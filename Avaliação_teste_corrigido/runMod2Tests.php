<?php

require_once __DIR__ . '/carrinho_compras.php';
require_once __DIR__ . '/config.php';

//Módulo 2: Carrinho de Compras (carrinho\_compras.php)

//CARR-001 - Adicionar Novo Item ao Carrinho


function teste_carr_001() {
    // Limpa o carrinho antes de testar
    $GLOBALS['carrinho'] = [];

    // Executa a função que será testada
    $resultado = adicionar_item_carrinho(1, 2); // ID 1 = Camiseta

    $item = $GLOBALS['carrinho'][1] ?? null;

    if (
        $resultado['status'] === 'sucesso' &&
        isset($GLOBALS['carrinho'][1]) &&
        $item['quantidade'] === 2 &&
        isset($item['nome']) &&
        $item['nome'] === 'Camiseta' &&
        isset($item['preco']) &&
        $item['preco'] === 29.90
    ) {
        echo "✅ CARR-001 passou.\n";
    } else {
        echo "❌ CARR-001 falhou.\n";
        echo "Resultado da função:\n";
        print_r($resultado);
        echo "Conteúdo atual do carrinho:\n";
        print_r($GLOBALS['carrinho']);
    }
}

//CARR-002 - Adicionar Mais Unidades de Item Existente

teste_carr_001();

resetar_mock(); // limpa o carrinho e reseta tudo
adicionar_item_carrinho(1, 2); // CARR-001
$resultado = adicionar_item_carrinho(1, 3); // CARR-002

if (
    $resultado['status'] === 'sucesso' &&
    isset($GLOBALS['carrinho'][1]) &&
    $GLOBALS['carrinho'][1]['quantidade'] === 5
) {
    echo "✅ CARR-002 passou.\n";
} else {
    echo "❌ CARR-002 falhou.\n";
}

//CARR-003 - Remover Item do Carrinho

// Pré-condição: adicionar uma Calça Jeans (ID 2) ao carrinho
adicionar_item_carrinho(2, 1);

// Executa o teste de remoção
$resultado = remover_item_carrinho(2);

if (
    $resultado['status'] === 'sucesso' &&
    !isset($GLOBALS['carrinho'][2])
) {
    echo "✅ CARR-003 passou.\n";
} else {
    echo "❌ CARR-003 falhou.\n";
}

//CARR-004 - Atualizar Quantidade de Item (Diminuir)

// Pré-condição: garantir que o carrinho tenha 5 camisetas (ID 1)
resetar_mock();
adicionar_item_carrinho(1, 5); // adiciona 5 unidades

// Passo: atualizar a quantidade para 2
$resultado = atualizar_quantidade_item_carrinho(1, 2);

// Verificação
if (
    $resultado['status'] === 'sucesso' &&
    isset($GLOBALS['carrinho'][1]) &&
    $GLOBALS['carrinho'][1]['quantidade'] === 2
) {
    echo "✅ CARR-004 passou.\n";
} else {
    echo "❌ CARR-004 falhou.\n";
}

//CARR-005 - Atualizar Quantidade de Item (Para Zero/Remover)

// Pré-condição: garantir carrinho vazio e adicionar 1 tênis (ID 3)
resetar_mock();
adicionar_item_carrinho(3, 1);

// Passo: atualizar a quantidade para 0 (deve remover o item)
$resultado = atualizar_quantidade_item_carrinho(3, 0);

// Verificação
if (
    $resultado['status'] === 'sucesso' &&
    !isset($GLOBALS['carrinho'][3])
) {
    echo "✅ CARR-005 passou.\n";
} else {
    echo "❌ CARR-005 falhou.\n";
}

//CARR-006 - Calcular Total do Carrinho

// Limpa o carrinho para garantir estado inicial
resetar_mock();

// Adiciona os itens conforme pré-condições
adicionar_item_carrinho(1, 2); // 2 Camisetas
adicionar_item_carrinho(2, 1); // 1 Calça Jeans
adicionar_item_carrinho(3, 3); // 3 Tênis Esportivo

// Calcula o total do carrinho
$total = calcular_total_carrinho();

// Valor esperado
$valor_esperado = (29.90 * 2) + (89.90 * 1) + (150.00 * 3); // 599.70

// Verificação do resultado
if (abs($total - $valor_esperado) < 0.001) {
    echo "✅ CARR-006 passou.\n";
} else {
    echo "❌ CARR-006 falhou. Esperado: {$valor_esperado}, Obtido: {$total}\n";
}

?>