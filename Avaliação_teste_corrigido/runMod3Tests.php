<?php

require_once __DIR__ . '/pedidos.php';
require_once __DIR__ . '/config.php';

//Módulo 3: Pedidos (pedidos.php) 

//PED-001 - Criação de Pedido com Carrinho Válido

resetar_mock();  // Para garantir estado limpo
$GLOBALS['carrinho'] = [];
adicionar_item_carrinho(1, 1);
adicionar_item_carrinho(2, 1);

$resultado = criar_pedido();

if ($resultado['status'] === 'sucesso' 
    && $resultado['pedido']['status'] === 'pendente'
    && $GLOBALS['produtos'][1]['estoque'] === 49
    && $GLOBALS['produtos'][2]['estoque'] === 29
    && empty($GLOBALS['carrinho'])) {
    echo "✅ PED-001 passou.\n";
} else {
    echo "❌ PED-001 falhou.\n";
}

// PED-002 - Criação de Pedido com Carrinho Vazio

resetar_mock();
$GLOBALS['carrinho'] = []; // Garante que o carrinho esteja vazio

$resultado = criar_pedido();

if (
    $resultado['status'] === 'erro' &&
    $resultado['mensagem'] === 'Carrinho de compras vazio. Não é possível criar um pedido.'
) {
    echo "✅ PED-002 passou.\n";
} else {
    echo "❌ PED-002 falhou.\n";
}

// PED-003 - Criação de Pedido com Produto Inexistente no Catálogo


resetar_mock();

// Adiciona item inválido ao carrinho (produto ID 99 não existe)
$GLOBALS['carrinho'][99] = [
    'id' => 99,
    'nome' => 'Item Inexistente',
    'preco' => 10.00,
    'quantidade' => 1
];

$resultado = criar_pedido();

if (
    $resultado['status'] === 'erro' &&
    strpos($resultado['mensagem'], 'Produto não existe no catálogo') !== false
) {
    echo "✅ PED-003 passou.\n";
} else {
    echo "❌ PED-003 falhou.\n";
    print_r($resultado);
}

//PED-004 - Atualização de Status de Pedido - Transição Válida

resetar_mock();

// Cria um pedido válido para obter o ID
adicionar_item_carrinho(1, 1); // Camiseta
adicionar_item_carrinho(2, 1); // Calça Jeans
$resultado = criar_pedido();

if ($resultado['status'] === 'sucesso') {
    $pedido_id = $resultado['pedido']['id'];

    // Tenta atualizar o status para 'processando'
    $resultado_status = atualizar_status_pedido($pedido_id, 'processando');

    if (
        $resultado_status['status'] === 'sucesso' &&
        $GLOBALS['pedidos'][$pedido_id]['status'] === 'processando'
    ) {
        echo "✅ PED-004 passou.\n";
    } else {
        echo "❌ PED-004 falhou.\n";
        print_r($resultado_status);
    }
} else {
    echo "❌ PED-004 falhou ao criar pedido inicial.\n";
    print_r($resultado);
}

//PED-005 - Atualização de Status de Pedido - Transição Inválida Negada

resetar_mock();

// Cria um pedido válido
adicionar_item_carrinho(1, 1); // Camiseta
adicionar_item_carrinho(2, 1); // Calça Jeans
$resultado = criar_pedido();

if ($resultado['status'] === 'sucesso') {
    $pedido_id = $resultado['pedido']['id'];

    // Atualiza status para 'enviado'
    atualizar_status_pedido($pedido_id, 'processando');
    atualizar_status_pedido($pedido_id, 'enviado');
    atualizar_status_pedido($pedido_id, 'entregue');

    // Agora tenta voltar para 'processando' (inválido)
    $resultado_transicao = atualizar_status_pedido($pedido_id, 'processando');

    if (
        $resultado_transicao['status'] === 'erro' &&
        strpos($resultado_transicao['mensagem'], 'Transição de status inválida') !== false &&
        $GLOBALS['pedidos'][$pedido_id]['status'] === 'entregue'
    ) {
        echo "✅ PED-005 passou.\n";
    } else {
        echo "❌ PED-005 falhou.\n";
        print_r($resultado_transicao);
    }
} else {
    echo "❌ PED-005 falhou ao criar pedido inicial.\n";
    print_r($resultado);
}


?>