<?php
// config.php

// --- Produtos mock (simulando um banco de dados) ---
$GLOBALS['produtos'] = [
    1 => [
        'id' => 1,
        'nome' => 'Camiseta',
        'preco' => 29.90,
        'descricao' => 'Camiseta de algodão',
        'estoque' => 50,
        'categoria' => 'Roupas'
    ],
    2 => [
        'id' => 2,
        'nome' => 'Calça Jeans',
        'preco' => 89.90,
        'descricao' => 'Calça jeans slim fit',
        'estoque' => 30,
        'categoria' => 'Roupas'
    ],
    3 => [
        'id' => 3,
        'nome' => 'Tênis Esportivo',
        'preco' => 150.00,
        'descricao' => 'Tênis para corrida',
        'estoque' => 20,
        'categoria' => 'Calçados'
    ],
    4 => [
        'id' => 4,
        'nome' => 'Boné',
        'preco' => 25.00,
        'descricao' => 'Boné unissex',
        'estoque' => 10,
        'categoria' => 'Acessórios'
    ]
];

// --- Carrinho de compras inicial (vazio) ---
$GLOBALS['carrinho'] = [];

// --- Lista de pedidos (vazio no início) ---
$GLOBALS['pedidos'] = [];

// --- Controle do próximo ID de pedido ---
$GLOBALS['next_pedido_id'] = 1;


/**
 * Adiciona um item ao carrinho de compras.
 * Se o item já existir, incrementa a quantidade.
 *
 * @param int $produto_id ID do produto a ser adicionado.
 * @param int $quantidade Quantidade a ser adicionada.
 * @return array Resultado da operação com status e mensagem.
 */
function adicionar_item_carrinho($produto_id, $quantidade) {
    if (!isset($GLOBALS['produtos'][$produto_id])) {
        return ['status' => 'erro', 'mensagem' => 'Produto não encontrado no catálogo.'];
    }

    if (!is_numeric($quantidade) || $quantidade <= 0 || floor($quantidade) != $quantidade) {
        return ['status' => 'erro', 'mensagem' => 'Quantidade inválida. Deve ser um número inteiro positivo.'];
    }

    $produto = $GLOBALS['produtos'][$produto_id];

    if (isset($GLOBALS['carrinho'][$produto_id])) {
        $GLOBALS['carrinho'][$produto_id]['quantidade'] += $quantidade;
    } else {
        $GLOBALS['carrinho'][$produto_id] = [
            'id' => $produto_id,
            'nome' => $produto['nome'],
            'preco' => $produto['preco'],
            'quantidade' => $quantidade
        ];
    }

    return ['status' => 'sucesso', 'mensagem' => 'Item adicionado ao carrinho com sucesso.'];
}


/**
 * Remove um item do carrinho.
 *
 * @param int $produto_id ID do produto a ser removido.
 * @return array Status da operação (sucesso/erro) e mensagem.
 */
function remover_item_carrinho($produto_id) {
    if (!isset($GLOBALS['carrinho'][$produto_id])) {
        return ['status' => 'erro', 'mensagem' => 'Item não encontrado no carrinho.'];
    }

    unset($GLOBALS['carrinho'][$produto_id]);

    return ['status' => 'sucesso', 'mensagem' => 'Item removido do carrinho.'];
}


/**
 * Atualiza a quantidade de um item no carrinho.
 *
 * @param int $produto_id ID do produto a ser atualizado.
 * @param int $nova_quantidade Nova quantidade desejada.
 * @return array Resultado da operação com status e mensagem.
 */
function atualizar_quantidade_item_carrinho($produto_id, $nova_quantidade) {
    // Verifica se o item existe no carrinho
    if (!isset($GLOBALS['carrinho'][$produto_id])) {
        return ['status' => 'erro', 'mensagem' => 'Item não encontrado no carrinho.'];
    }

    // Verifica se a quantidade é válida (inteiro >= 0)
    if (!is_numeric($nova_quantidade) || floor($nova_quantidade) != $nova_quantidade || $nova_quantidade < 0) {
        return ['status' => 'erro', 'mensagem' => 'Quantidade inválida para atualização.'];
    }

    // Se for 0, remove o item
    if ($nova_quantidade === 0) {
        unset($GLOBALS['carrinho'][$produto_id]);
        return ['status' => 'sucesso', 'mensagem' => 'Item removido do carrinho.'];
    }

    // Atualiza a quantidade
    $GLOBALS['carrinho'][$produto_id]['quantidade'] = $nova_quantidade;

    return ['status' => 'sucesso', 'mensagem' => 'Quantidade do item atualizada.'];
}

function calcular_total_carrinho() {
    $total = 0.0;

    foreach ($GLOBALS['carrinho'] as $produto_id => $item) {
        if (!isset($GLOBALS['produtos'][$produto_id])) {
            // Produto não encontrado, ignora item
            continue;
        }

        $produto = $GLOBALS['produtos'][$produto_id];

        // Soma preço * quantidade
        $total += $produto['preco'] * $item['quantidade'];
    }

    return $total;
}


?>