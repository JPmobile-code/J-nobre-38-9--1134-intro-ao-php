<?php

/*
Ternário:
[OPERAÇÃO LOGICA] ? [VALOR SE VERDADEIRO] : [VALOR ALTERNATIVO];

Ternário curto (short ternary):
[VALOR A SER COMPARADO] ?: [VALOR ALTERNATIVO];

Exemplo de ternário:
$valor = true : 'Verdadeiro' : 'Falso';

Exemplo de ternário curto:
$valor = 'Verdadeiro' ?: 'Falso';

Quando usamos o ternário curto?
Quando o valor que comparamos é o valor que iremos usar, exemplo?
'O nome existe? Use ele, senão, use a alternativa'
Exemplo, se o valor comparado é o valor a ser usado, usa-se ternário quando o valor for suficiente na comparação e no uso.
*/

$nome = '';
$nomeDoUsuario = $nome ? $nome : 'Visitante'; // Ternário

echo $nomeDoUsuario . PHP_EOL;

$nome = 'João';
$nomeDoUsuario = $nome ? $nome : 'Visitante'; // Ternário

echo $nomeDoUsuario . PHP_EOL;

$nome = 'João';
$nomeDoUsuario = $nome ?: 'Visitante'; // Ternário curto

echo $nomeDoUsuario . PHP_EOL;
