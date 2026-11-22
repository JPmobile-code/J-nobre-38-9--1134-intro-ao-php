<?php

$idade = 15;

// true/false

if ($idade >= 18) {
    echo "Maior de idade";
}

$pseudoFalsos = [
    null,
    '',
    0,
    [],
    '0',
];
$nome = '';
$nome = 'João';

if (!empty($nome)) {
    echo "Olá {$nome}";
    echo PHP_EOL;
}

if ($nome) {
    echo "Olá {$nome}";
    echo PHP_EOL;
}

echo $nome ? 'tem nome' : 'sem nome';
echo PHP_EOL;
