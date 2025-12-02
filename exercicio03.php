<?php
//Desenvolva um programa que, usando um laço while, exiba a tabuada completa do número 5, indo do multiplicador 1 até o multiplicador 10.

$tabuada = 5 ;
$contador = 1 ;

while($contador <= 10 ){
    $resultado = $tabuada * $contador;
    echo" 5 X = ".$contador." = ".$resultado." <br>";
    $contador++ ;
 }


?>