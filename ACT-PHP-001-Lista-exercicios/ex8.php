<!--
Data: 15/03/2026
Autor: Benjamin Felippe,  Gabriel Araujo
Objetivo: Desenvolver a lógica de programação utilizando PHP, aplicando estruturas condicionais, laços de repetição, funções e organização de código.

Exercício 8 - Intervalo entre 100 e 200
Faça um programa que receba um número e diga se este número está no intervalo entre 100 e 200.
-->

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 8</title>
</head>
<body>
    <form action="ex8.php" class="form" method="POST">
        <label for="n">Digite o 1º número: </label>
        <input type="text" name="n">

        <button type="submit">Somar 0 até N</button>
    </form>

</body>
</html>

<?php
function somaAte($n) {
    $soma = 0;
    $i = 0;
    while ($i <= $n) {
        $soma += $i;
        $i++;
    }
    return $soma;
}

if (isset($_POST["n"])) {
    $n = $_POST["n"];
    $resultado = somaAte($n);
    echo "A soma de 0 aaté $n é: $resultado";
}
?>