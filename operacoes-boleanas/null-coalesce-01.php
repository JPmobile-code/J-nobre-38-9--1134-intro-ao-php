<?php

// echo 'Olá ' . $nome; // PHP Warning:  Undefined variable $nome

echo 'Olá ' . ($nome ?? 'Visitante'); // Não dá erro, mesmo $nome não exitindo

echo PHP_EOL;

$usuario = [
    'enderecos' => [
        'casa' => [
            'logradouro' => '',
            'numero' => '',
            'cep' => null,
            'bairro' => '',
            'cidade' => '',
            'uf' => '',
        ],
        'trabalho' => [
            'logradouro' => '',
            'numero' => '',
            'bairro' => '',
            'cep' => '',
            'cidade' => '',
            'uf' => '',
        ],
    ],
];

echo 'CEP: ' . ($usuario['enderecos']['casa']['cep'] ?? 'sem cep');

echo PHP_EOL;
$algo = null;
$algo2 = 'algo aqui';
echo '|' . ($usuario['algo que nao existe'] ?? null ?? $algo ?? null ?? $noExiste ?? $algo2 ?? 'ok') . '|';
echo PHP_EOL;

$saida = $algo3 ?? null ?? null ?? null ?? 'teste';
echo $saida . PHP_EOL;
