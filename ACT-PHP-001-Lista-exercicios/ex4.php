<!--
Data: 15/03/2026
Autor: Benjamin Felippe,  Gabriel Araujo
Objetivo: Desenvolver a lógica de programação utilizando PHP, aplicando estruturas condicionais, laços de repetição, funções e organização de código.

Exercício 4 - Leia um número n e imprima n linhas no seguinte formato (exemplo para n = 6):

1
1 2
1 2 3
1 2 3 4
1 2 3 4 5
1 2 3 4 5 6

-->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 4</title>
</head>
<body>
    <form action="ex4.php" class="form" method="POST">
        <label for="n">Digite um número: </label>
        <input type="text" name="n">

        <button type="submit">Desenhar Triângulo</button>
    </form>
</body>
</html>

<?php
$n = $_POST["n"];
$i = 1;
while($i <= $n){
    $x = 1;
    while($x <= $i){
        echo $x , " ";
        $x++;
    }
    echo "<br>";
    $i++;
}
?>