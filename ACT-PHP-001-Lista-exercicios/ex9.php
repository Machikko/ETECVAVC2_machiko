<!--
Data: 15/03/2026
Autor: Benjamin Felippe,  Gabriel Araujo
Objetivo: Desenvolver a lógica de programação utilizando PHP, aplicando estruturas condicionais, laços de repetição, funções e organização de código.

Exercício 9 - Crie uma função:

function media($v)

Que receba uma lista de números reais e retorne a média aritmética. -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 9</title>
</head>
<body>
<?php
function Media($v) {
    $soma = 0;
    $i = 0;
    while ($i < count($v)) {
        $soma += $v[$i];
        $i++;
    }
    return count($v) > 0 ? $soma / count($v) : 0;
}

if (!isset($_POST["calcular"])) {
    echo "<form action='' method='POST'>";
    echo "<label>Quantos números deseja calcular a média? </label>";
    echo "<input type='text' name='n_media'><br>";
    echo "<button type='submit'>Enviar</button>";
    echo "</form>";
}

if (isset($_POST["n_media"]) && !isset($_POST["calcular"])) {
    $n_media = $_POST["n_media"];
    echo "<form action='' method='POST'>";
    for ($i = 1; $i <= $n_media; $i++) {
        echo "<label>$iº número: </label>";
        echo "<input type='text' name='n$i'><br>";
    }
    echo "<input type='hidden' name='n_media' value='$n_media'>";
    echo "<button type='submit' name='calcular'>Calcular Média</button>";
    echo "</form>";
}

if (isset($_POST["calcular"])) {
    $n_media = $_POST["n_media"];
    $lista = [];
    for ($i = 1; $i <= $n_media; $i++) {
        $lista[] = $_POST["n$i"];
    }
    $resultado = Media($lista);
    echo "<br>A média dos $n_media números é: $resultado";
}
?>
</body>
</html>