<!--
Data: 15/03/2026
Autor: Benjamin Felippe,  Gabriel Araujo
Objetivo: Desenvolver a lógica de programação utilizando PHP, aplicando estruturas condicionais, laços de repetição, funções e organização de código.

Exercício 2 - Faça um programa que leia um caractere "F" ou "C", indicando se o valor informado está em Fahrenheit ou Celsius.
Depois, o programa deve converter para a outra unidade.

Fórmula: C = 5/9 × (F − 32)-->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercício 2</title>
</head>
<body>
    <form action="ex2.php" class="form" method="POST">
        <label for="text">qual a temperatura:</label>
        <input type="text" name="text">

        <button type="submit">Converter</button>
    </form>

</body>
</html>

<?php
    $text = $_POST["text"];

    if(str_contains($text, 'F')){
        $n = explode('F', $text);
        $n = $n[0];
        $conta = ($n - 32) * 5/9;
        echo "$conta °C";
    }
    else if(str_contains($text, 'C')){
        $n = explode('C', $text);
        $n = $n[0];
        $conta = ($n * 9/5) + 32;
        echo "$conta °F";
    }
    else{
        echo "digte uma temperatura valida ex:30F/30C";
    }
?>