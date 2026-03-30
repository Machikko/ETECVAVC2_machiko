<!--
Data: 15/03/2026
Autor: Benjamin Felippe,  Gabriel Araujo
Objetivo: Desenvolver a lógica de programação utilizando PHP, aplicando estruturas condicionais, laços de repetição, funções e organização de código.

Exercício 3 - Faça um programa que leia dois números e um operador ("+", "-", "*" ou "/").
O programa deve mostrar o resultado da operação.-->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercício 3</title>
</head>
<body>
    <form action="ex3.php" method="post">
        <label for="conta">Conta:</label>
        <input type="text" name="conta">
        <button type="submit">Go</button>
    </form>
</body>
</html>

<?php

    $conta = $_POST["conta"];
    $r = null;
    if(str_contains($conta,'+')){
        $temp = explode('+',$conta);
        $r=$temp[0] + $temp[1];
        echo "O resultado é $r";
    }
    elseif(str_contains($conta,'-')){
        $temp = explode('-',$conta);
        $r=$temp[0] - $temp[1];
        echo "O resultado é $r";
    }
     elseif(str_contains($conta,'*')){
        $temp = explode('*',$conta);
        $r=$temp[0] * $temp[1];
        echo "O resultado é $r";
    }
     elseif(str_contains($conta,'/')){
        $temp = explode('/',$conta);
        $r=$temp[0] / $temp[1];
        echo "O resultado é $r";
    }
    else{
        echo "digite uma operação de acordo com as especificaçãoes";
    }

   

?>