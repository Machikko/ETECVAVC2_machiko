<!--
Data: 15/03/2026
Autor: Benjamin Felippe,  Gabriel Araujo
Objetivo: Desenvolver a lógica de programação utilizando PHP, aplicando estruturas condicionais, laços de repetição, funções e organização de código.

Exercício 5 - Leia 5 números inteiros e mostre a soma dos fatoriais desses números. -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 5</title>
</head>
<body>
    <form action="ex5.php" class="form" method="POST">
        <label>Número 1:</label>
        <input type="text" name="n1"><br>
        <label>Número 2:</label>
        <input type="text" name="n2"><br>
        <label>Número 3:</label>
        <input type="text" name="n3"><br>
        <label>Número 4:</label>
        <input type="text" name="n4"><br>
        <label>Número 5:</label>
        <input type="text" name="n5"><br>
        <button type="submit">Calcular</button>
    </form>
</body>
</html>

<?php

    $n1 = $_POST["n1"];
    $n2 = $_POST["n2"];
    $n3 = $_POST["n3"];
    $n4 = $_POST["n4"];
    $n5 = $_POST["n5"];

    $nums = [$n1, $n2, $n3, $n4, $n5];

    $soma = 0;
    $i = 0;
    while ($i < 5) {
        $num = (int)$nums[$i];
        $fat = 1;
        $n = 1;
        while ($n <= $num) {
            $fat *= $n;
            $n++;
        }
        $soma += $fat;
        $i++;
    }

    echo "A soma dos fatoriais é: $soma";
    ?>