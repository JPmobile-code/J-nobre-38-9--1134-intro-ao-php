<?php

$pseudoFalsos = [
    null, // false
    '', // false
    0, // false
    [], // false
    '0', // false
];

$valores = [
    null, // false
    '', // false
    0, // false
    [], // false
    '0', // false
    '.', // true
    ' ', // true
    ['.'], // true
    [[]], // true
    [null], // true
    [0], // true
    [1], // true
];
foreach ($valores as $item) {
    echo var_export($item, true)  .' = '.  var_export(boolval($item), true);
    echo PHP_EOL;
}

$nomes = [1];

// echo $nomes ? 'tem algum nome' : 'tem NENHUM nome';
echo PHP_EOL;
