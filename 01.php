<?php
//Verifica se o formulário foi enviado

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //Recebe a temperatura do formulário e converte para float
    $temperatura = floatval($_POST["temperatura"]);

    //Verifica a condição de acordo com a tabela
    if ($temperatura >= 40.0) {
        echo "Risco Elevado";

    } else if ($temperatura >= 39.0 && $temperatura <= 39.9) {
        echo "Febre Alta";

    } else if ($temperatura >= 37.8 && $temperatura <= 38.9) {
        echo "Febre";

    } else if ($temperatura >= 37.3 && $temperatura <= 37.7) {
        echo "Atenção";

    } else if ($temperatura >= 36.0 && $temperatura <= 37.2) {
        echo "Normal";

    } else if ($temperatura < 35) {
        echo "Hipotermia";
        
    } else {
        echo "Temperatura inválida";
    }
}
   


