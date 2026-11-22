<?php

/*
Ternário (ternary):
[OPERAÇÃO LOGICA] ? [VALOR SE VERDADEIRO] : [VALOR ALTERNATIVO];

Exemplo
$valor = true : 'Verdadeiro' : 'Falso';
*/

$idade = 17;

if ($idade >= 18) {
    $resultado = 'Maior de idade';
} else {
    $resultado = 'Menor de idade';
}

echo $resultado . PHP_EOL;

$idade = 19;
$resultado = $idade >= 18 ? 'Maior de idade' : 'Menor de idade';

echo $resultado . PHP_EOL;

$nome = '';
$mensagem = $nome ? "Olá {$nome}" : 'Olá visitante';

echo $mensagem . PHP_EOL;

$nome = 'João';
$mensagem = $nome ? "Olá {$nome}" : 'Olá visitante';

echo $mensagem . PHP_EOL;
