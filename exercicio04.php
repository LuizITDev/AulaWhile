<?php
//Crie um programa que utilize while para somar todos os números de 1 até 100. Durante o laço, o programa deve acumular o valor total em uma variável e ao final exibir o resultado.
$contador = 0 ;
$resultado = 0;


while($contador <=100){
    $resultado = $contador + $resultado ;
    
    $contador++;
}
echo "o valor total é : $resultado <br>";

?>