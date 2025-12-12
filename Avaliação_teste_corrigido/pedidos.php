<?php

//1. Função adicionar_item_carrinho função não deveria estar aqui 
//Além disso, a função contém bugs:
//Multiplica a quantidade por 2
//O array que adiciona ao carrinho não inclui nome e preço
//2. Na função atualizar_status_pedido: erro na regra de transição para 'entregue'
//'entregue' => ['processando'], não faz sentido (voltar de entregue para processando).
//3.criação da função criar pedido

// pedidos.php

require_once __DIR__ . '/config.php';                 // Variáveis globais
require_once __DIR__ . '/produtos_catalogo.php';      // Para usar atualizar_estoque
require_once __DIR__ . '/carrinho_compras.php';       // Para usar calcular_total_carrinho()

/**
 * Atualiza o status de um pedido.
 */
function atualizar_status_pedido($pedido_id, $novo_status) {
    if (!isset($GLOBALS['pedidos'][$pedido_id])) {
        return ['status' => 'erro', 'mensagem' => 'Pedido não encontrado.'];
    }

    $status_validos = ['pendente', 'processando', 'enviado', 'entregue', 'cancelado'];
    if (!in_array($novo_status, $status_validos)) {
        return ['status' => 'erro', 'mensagem' => 'Status inválido: ' . $novo_status];
    }

    $pedido = &$GLOBALS['pedidos'][$pedido_id];
    $status_atual = $pedido['status'];

    $transicoes_validas = [
        'pendente' => ['processando', 'cancelado'],
        'processando' => ['enviado', 'cancelado'],
        'enviado' => ['entregue'],
        'entregue' => [],
        'cancelado' => [],
    ];

    if (!in_array($novo_status, $transicoes_validas[$status_atual])) {
        return [
            'status' => 'erro',
            'mensagem' => "Transição de status inválida de '{$status_atual}' para '{$novo_status}'."
        ];
    }

    $pedido['status'] = $novo_status;
    return [
        'status' => 'sucesso',
        'mensagem' => "Status do pedido {$pedido_id} atualizado para '{$novo_status}'.",
        'novo_status' => $novo_status
    ];
}

/**
 * Cria um novo pedido com base no carrinho atual.
 */
function criar_pedido() {
    if (empty($GLOBALS['carrinho'])) {
        return ['status' => 'erro', 'mensagem' => 'Carrinho de compras vazio. Não é possível criar um pedido.'];
    }

    $itens_pedido = [];

    foreach ($GLOBALS['carrinho'] as $item) {
        $produto_id = $item['id'];
        $quantidade = $item['quantidade'];

        if (!isset($GLOBALS['produtos'][$produto_id])) {
            return ['status' => 'erro', 'mensagem' => "Produto não existe no catálogo: ID {$produto_id}"];
        }

        $produto = $GLOBALS['produtos'][$produto_id];

        if ($produto['estoque'] < $quantidade) {
            return ['status' => 'erro', 'mensagem' => "Estoque insuficiente para '{$produto['nome']}'."];
        }

        $resultado = atualizar_estoque($produto_id, -$quantidade);
        if ($resultado['status'] === 'erro') {
            return $resultado;
        }

        $itens_pedido[] = [
            'id' => $produto_id,
            'nome' => $produto['nome'],
            'preco' => $produto['preco'],
            'quantidade' => $quantidade
        ];
    }

    $pedido_id = $GLOBALS['next_pedido_id']++;
    $pedido = [
        'id' => $pedido_id,
        'itens' => $itens_pedido,
        'status' => 'pendente',
        'total' => array_reduce($itens_pedido, function ($soma, $item) {
            return $soma + ($item['preco'] * $item['quantidade']);
        }, 0)
    ];

    $GLOBALS['pedidos'][$pedido_id] = $pedido;
    $GLOBALS['carrinho'] = []; // Limpa o carrinho após o pedido

    return ['status' => 'sucesso', 'mensagem' => 'Pedido criado com sucesso.', 'pedido' => $pedido];
}

?>