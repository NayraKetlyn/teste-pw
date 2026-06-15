<?php
//Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //Recebe os dois primeiros termos do formulário e converte para float
    $termo1 = floatval($_POST["termo1"]);
    $termo2 = floatval($_POST["termo2"]);

    //Inicializa um array para armazenar os termos da série
    $fetuccine = array($termo1, $termo2);

    //Gera os próximos 10 termos da série de FETUCCINE
    for ($i = 2; $i < 10; $i++) {
        if ($i % 2 == 0) { // Para i ímpar, soma os dois termos anteriores
            $fetuccine[$i] = $fetuccine[$i - 1] + $fetuccine[$i - 2];
        } else { // Para i par, subtrai os dois termos anteriores
            $fetuccine[$i] = $fetuccine[$i - 1] - $fetuccine[$i - 2];
        }
    }

    //Imprime os 10 primeiros termos da série de FETUCCINE
    foreach ($fetuccine as $index => $termo) {
        echo "Termo " . ($index + 1) . ": " . $termo . "<br>";
    }
}