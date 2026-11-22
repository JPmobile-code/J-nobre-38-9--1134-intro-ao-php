<?php

// padrão procedural
$nome = '';

$nomeDoUsuario = '';

if ($nome && trim($nome)) {
    $nomeDoUsuario = trim($nome);
} else {
    $nomeDoUsuario = 'Visitante';
}
echo $nomeDoUsuario . PHP_EOL;

// aplicando elsess com padrão 'funcional'

$obterNome = function (?string $nome) {
    if (!$nome || !trim($nome)) { // early return
        return 'Visitante';
    }

    return trim($nome);
};

$nomeDoUsuario = $obterNome($nome);

echo $nomeDoUsuario . PHP_EOL;
