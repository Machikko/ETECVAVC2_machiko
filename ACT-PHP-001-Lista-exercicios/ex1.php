<!--
Data: 15/03/2026
Autor: Benjamin Felippeッ,  Gabriel Araujo
Objetivo: Desenvolver a lógica de programação utilizando PHP, aplicando estruturas condicionais, laços de repetição, funções e organização de código.

Exercício 1 - Intervalo entre 100 e 200
Faça um programa que receba um número e diga se este número está no intervalo entre 100 e 200.
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercio1</title>
</head>
<body>
    <form action="ex1.php" method="post">
        <label for="n1">Número:</label>
        <input type="text" name="n1">
        <button type="submit">Verificar se esta entre 100 e 200</button>
    </form>
</body>
</html>
<?php 
$n1 = $_POST["n1"];

    if($n1 >= 100 && $n1 <= 200){
    echo "$n1 está entre 100 e 200";
} 
    else {
    echo "$n1 não está entre 100 e 200";
}

?>