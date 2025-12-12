<?php

// Verificação is_numeric(): garante que o valor é um número ou string numérica ("123.45").
// Conversão explícita para float: evita bugs com strings numéricas.
// Formatação sempre com 2 casas decimais.

/**
 * Formata um número para o formato de moeda brasileira (R$).
 * @param float|int|string $valor O valor a ser formatado.
 * @return string O valor formatado como moeda ou mensagem de erro.
 */
function formatar_preco_brl($valor) {
    if (!is_numeric($valor)) {
        return 'Valor inválido';
    }
    return 'R$ ' . number_format((float)$valor, 2, ',', '.');
}

?>