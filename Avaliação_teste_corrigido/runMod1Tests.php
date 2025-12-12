<?php

require_once __DIR__ . '/produtos_catalogo.php';
require_once __DIR__ . '/config.php';

//Módulo 1: Produtos e Catálogo (produtos\_catalogo.php) 

//PROD-001 - Validação de Produto Válido

$resultado = validar_produto('Camisa Polo', 120.00, 'Camisa de algodão, tamanho M', 30);

if ($resultado['status'] === 'sucesso') {
    echo "✅ PROD-001 passou.\n";
} else {
    echo "❌ PROD-001 falhou. Resultado: ";
    print_r($resultado);
}

//PROD-002 - Validação de Produto com Nome Vazio

$resultado = validar_produto('', 50.00, 'Vestido de verão', 10);

if (
    $resultado['status'] === 'erro' &&
    in_array("Nome do produto não pode ser vazio.", $resultado['mensagens'])
) {
    echo "✅ PROD-002 passou.\n";
} else {
    echo "❌ PROD-002 falhou. Resultado:\n";
    print_r($resultado);
}



// Teste PROD-003 - Validação de Produto com Preço Negativo

function teste_prod_003() {
    $resultado = validar_produto('Meia Esportiva', -10.00, 'Par de meias', 100);
    
    if ($resultado['status'] === 'erro' && in_array("Preço deve ser um número positivo.", $resultado['mensagens'])) {
        echo "✅ PROD-003 passou.\n";
    } else {
        echo "❌ PROD-003 falhou.\n";
        print_r($resultado);
    }
}

teste_prod_003();

//PROD-004 - Validação de Produto com Estoque Não Numérico

function teste_prod_004() {
    $resultado = validar_produto('Cinto de Couro', 75.00, 'Cinto marrom', 'vinte');
    
    if ($resultado['status'] === 'erro' && in_array("Estoque deve ser um número inteiro não negativo.", $resultado['mensagens'])) {
        echo "✅ PROD-004 passou.\n";
    } else {
        echo "❌ PROD-004 falhou.\n";
        print_r($resultado);
    }
}

teste_prod_004();

//PROD-005 - Busca de Produto por Nome

function teste_prod_005() {
    $resultados = buscar_produtos('Camiseta', 'nome');

    $achou = false;
    foreach ($resultados as $produto) {
        if ($produto['nome'] === 'Camiseta') {
            $achou = true;
            break;
        }
    }

    if ($achou) {
        echo "✅ PROD-005 passou.\n";
    } else {
        echo "❌ PROD-005 falhou.\n";
        print_r($resultados);
    }
}

teste_prod_005();

//Teste ID: PROD-006 - Busca de Produto por Categoria

function teste_prod_006() {
    $resultados = buscar_produtos('Roupas', 'categoria');

    $nomes_esperados = ['Camiseta', 'Calça Jeans'];
    $nomes_encontrados = array_map(fn($p) => $p['nome'], $resultados);

    // Verifica se todos os esperados estão nos resultados
    $todos_presentes = true;
    foreach ($nomes_esperados as $nome) {
        if (!in_array($nome, $nomes_encontrados)) {
            $todos_presentes = false;
            break;
        }
    }

    if ($todos_presentes) {
        echo "✅ PROD-006 passou.\n";
    } else {
        echo "❌ PROD-006 falhou.\n";
        print_r($resultados);
    }
}

teste_prod_006();

//PROD-007 - Busca de Produto por ID (String e Int)

function teste_prod_007() {
    // Busca com ID inteiro
    $resultado_int = buscar_produtos(2, 'id');
    // Busca com ID string
    $resultado_str = buscar_produtos('2', 'id');

    $esperado = 'Calça Jeans';

    $passou_int = !empty($resultado_int) && $resultado_int[0]['nome'] === $esperado;
    $passou_str = !empty($resultado_str) && $resultado_str[0]['nome'] === $esperado;

    if ($passou_int && $passou_str) {
        echo "✅ PROD-007 passou.\n";
    } else {
        echo "❌ PROD-007 falhou.\n";
        echo "Resultado ID inteiro:\n";
        print_r($resultado_int);
        echo "Resultado ID string:\n";
        print_r($resultado_str);
    }
}

teste_prod_007();

//PROD-008 - Atualização de Estoque - Decremento

function teste_prod_008() {
    // Estoque inicial do produto 'Camiseta' (ID 1)
    $estoque_inicial = $GLOBALS['produtos'][1]['estoque'];

    // Decrementa 10 unidades do estoque
    $resultado = atualizar_estoque(1, -10);

    $estoque_esperado = $estoque_inicial - 10;
    $estoque_atual = $GLOBALS['produtos'][1]['estoque'];

    if ($resultado['status'] === 'sucesso' && $estoque_atual === $estoque_esperado) {
        echo "✅ PROD-008 passou.\n";
    } else {
        echo "❌ PROD-008 falhou.\n";
        echo "Resultado da função:\n";
        print_r($resultado);
        echo "Estoque esperado: $estoque_esperado\n";
        echo "Estoque atual: $estoque_atual\n";
    }
}

teste_prod_008();

//PROD-009 - Atualização de Estoque - Insuficiente

function teste_prod_009() {
    // Estoque inicial do produto 'Tênis Esportivo' (ID 3)
    $estoque_inicial = $GLOBALS['produtos'][3]['estoque'];

    // Tenta decrementar 25 unidades, que é maior que o estoque atual
    $resultado = atualizar_estoque(3, -25);

    $estoque_atual = $GLOBALS['produtos'][3]['estoque'];

    if (
        $resultado['status'] === 'erro' && 
        $resultado['mensagem'] === 'Estoque insuficiente para esta operação.' &&
        $estoque_atual === $estoque_inicial
    ) {
        echo "✅ PROD-009 passou.\n";
    } else {
        echo "❌ PROD-009 falhou.\n";
        echo "Resultado da função:\n";
        print_r($resultado);
        echo "Estoque esperado (sem alteração): $estoque_inicial\n";
        echo "Estoque atual: $estoque_atual\n";
    }
}

teste_prod_009();

?>