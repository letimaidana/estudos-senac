<?php

//1. Erro de digitação no nome do campo:No validar_produto:
//2. Adição forçada de erro sempre, mesmo que tudo esteja certo:
//$erros[] = "ERRO EXPLÍCITO DE VALIDAÇÃO.";
//Essa linha deve ser removida, ou o teste nunca passará mesmo com dados válidos.
// 3. Comparação de ID com tipo incorreto (string vs inteiro): No buscar_produtos
//} elseif ($tipo === 'id' && $produto['id'] === $termo) { // BUG SUTIL
//Aqui, $produto['id'] é um inteiro, mas $termo pode vir como string.

// produtos_catalogo.php
require_once __DIR__ . '/config.php';

/**
 * Valida os dados de entrada de um novo produto.
 */
function validar_produto($nome, $preco, $descricao, $estoque) {
    $erros = [];

    if (empty($nome)) {
        $erros[] = "Nome do produto não pode ser vazio.";
    }
    if (!is_numeric($preco) || $preco <= 0) {
        $erros[] = "Preço deve ser um número positivo.";
    }
    if (empty($descricao)) {
        $erros[] = "Descrição do produto não pode ser vazia.";
    }
    if (!is_numeric($estoque) || $estoque < 0 || floor($estoque) != $estoque) {
        $erros[] = "Estoque deve ser um número inteiro não negativo.";
    }

    if (empty($erros)) {
        return ['status' => 'sucesso'];
    } else {
        return ['status' => 'erro', 'mensagens' => $erros];
    }
}

/**
 * Busca produtos por nome, categoria ou ID.
 */
function buscar_produtos($termo, $tipo = 'nome') {
    $resultados = [];
    foreach ($GLOBALS['produtos'] as $produto) {
        if ($tipo === 'nome' && stripos($produto['nome'], $termo) !== false) {
            $resultados[] = $produto;
        } elseif ($tipo === 'categoria' && stripos($produto['categoria'], $termo) !== false) {
            $resultados[] = $produto;
        } elseif ($tipo === 'id' && $produto['id'] === (int)$termo) {
            $resultados[] = $produto;
        }
    }
    return $resultados;
}

/**
 * Atualiza o estoque de um produto.
 */
function atualizar_estoque($produto_id, $quantidade) {
    if (!isset($GLOBALS['produtos'][$produto_id])) {
        return ['status' => 'erro', 'mensagem' => 'Produto não encontrado.'];
    }

    $produto = &$GLOBALS['produtos'][$produto_id];
    $novo_estoque = $produto['estoque'] + $quantidade;

    if ($novo_estoque < 0) {
        return ['status' => 'erro', 'mensagem' => 'Estoque insuficiente para esta operação.'];
    }

    $produto['estoque'] = $novo_estoque;
    return ['status' => 'sucesso', 'mensagem' => 'Estoque atualizado com sucesso.'];
}
?>
