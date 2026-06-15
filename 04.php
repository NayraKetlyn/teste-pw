<?php
$v = [3, 5, 7, 2, 8, 10, 4, 6, 1, 9]; // Inicializa o vetor com os valores
$n = count($v); // Obtém o número de elementos no vetor

// Implementação do algoritmo de ordenação por seleção (ordem decrescente)
for ($i = 0; $i < $n - 1; $i++) {
    $maxIndex = $i; // Assume que o elemento na posição $i é o maior
    for ($j = $i + 1; $j < $n; $j++) {
        if ($v[$j] > $v[$maxIndex]) { // Compara os elementos
            $maxIndex = $j; // Atualiza o índice do maior elemento
        }
    }
    // Troca os elementos
    $temp = $v[$i];
    $v[$i] = $v[$maxIndex];
    $v[$maxIndex] = $temp;
}

// Exibe os valores organizados em ordem decrescente
for ($i = 0; $i < $n; $i++) {
    echo $v[$i] . " ";
}
?>