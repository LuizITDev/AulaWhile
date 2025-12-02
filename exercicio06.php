<?php
//Crie um programa que use while para mostrar todos os números que são múltiplos de 3 no intervalo de 1 a 30. Apenas os números divisíveis por 3 devem ser exibidos.
$contador = 0; 
$resultado = $contador & 3;

while($contador <=30){
    echo "o valor é : $resultado <br>" ;
    $contador++;


}



?>