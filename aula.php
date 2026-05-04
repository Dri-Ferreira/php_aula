<?php

$peso = (float)readline("Digite seu peso: ");
$altura = (float)readline("Digite sua altura: ");

// Cálculo do IMC
$imc = $peso / ($altura * $altura);

// Exibindo o IMC formatado com 2 casas decimais e quebra de linha
// Usamos PHP_EOL para pular a linha
echo "IMC calculado: " . number_format($imc, 2 ). "\n";

// Classificação
if ($imc < 18.5) {
    echo "Classificação: Magreza \n" ;
} elseif ($imc < 25) {
    echo "Classificação: Normal \n" ;
} elseif ($imc < 30) {
    echo "Classificação: Sobrepeso \n" ;
} elseif ($imc < 35) {
    echo "Classificação: Obesidade \n " ;
} else {
    echo "Classificação: Obesidade Grave \n" ;
}

?>