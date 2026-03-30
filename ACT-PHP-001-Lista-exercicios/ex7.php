<!--
Data: 15/03/2026
Autor: Benjamin Felippe,  Gabriel Araujo
Objetivo: Desenvolver a lógica de programação utilizando PHP, aplicando estruturas condicionais, laços de repetição, funções e organização de código.

Exercício 7 - Leia 8 números inteiros e separe em dois vetores:

Um vetor com números positivos
Um vetor com números negativos -->

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 7</title>
</head>
<body>
    <form action="ex7.php" class="form" method="POST">
        <label for="n1">1º número: </label>
        <input type="text" name="n1">
        <br>
        <label for="n2">2º número: </label>
        <input type="text" name="n2">
        <br>
        <label for="n3">3º número: </label>
        <input type="text" name="n3">
        <br>
        <label for="n4">4º número: </label>
        <input type="text" name="n4">
        <br>
        <label for="n5">5º número: </label>
        <input type="text" name="n5">
        <br>
        <label for="n6">6º número: </label>
        <input type="text" name="n6">
        <br>
        <label for="n7">7º número: </label>
        <input type="text" name="n7">
        <br>
        <label for="n8">8º número: </label>
        <input type="text" name="n8">
        <br>
        <button type="submit">Separá-los</button>
    </form>
</body>
</html>
<?php
$n1 = $_POST["n1"];
$n2 = $_POST["n2"];
$n3 = $_POST["n3"];
$n4 = $_POST["n4"];
$n5 = $_POST["n5"];
$n6 = $_POST["n6"];
$n7 = $_POST["n7"];
$n8 = $_POST["n8"];

$lista_n = [$n1, $n2, $n3, $n4, $n5, $n6, $n7, $n8];
$pos = [];
$neg = [];

foreach ($lista_n as $n) {
    if ($n > 0) $pos[] = $n;
    if ($n < 0) $neg[] = $n;
}

echo "Positivos: ";
foreach ($pos as $p) {
    echo $p . " ";
}

echo "<br>Negativos: ";
foreach ($neg as $n) {
    echo $n . " ";
}
?>