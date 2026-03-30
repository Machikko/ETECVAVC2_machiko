<!--
Data: 15/03/2026
Autor: Benjamin Felippe,  Gabriel Araujo
Objetivo: Desenvolver a lógica de programação utilizando PHP, aplicando estruturas condicionais, laços de repetição, funções e organização de código.

Exercício 6 - Leia um número n e mostre os n primeiros termos da sequência de Fibonacci.

Exemplo:
n = 12
Resultado:
0 1 1 2 3 5 8 13 21 34 55 89 -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 6</title>
</head>
<body>
    <form action="ex6.php" class="form" method="POST">
        <label for="n">Número: </label>
        <input type="text" name="n">

        <button type="submit">Fibonacci até N</button>
    </form>

</body>
</html>
<?php
$n = $_POST["n"];
$a = 0;
$b = 1;
$i = 0;

while ($i < $n) {
    echo $a . " ";
    $fib = $a + $b;
    $a = $b;
    $b = $fib;
    $i++;
}
?>