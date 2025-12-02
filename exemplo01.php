<?php 
//While
/*
Estrutura


Condição


Processo quando for verdadeiro


contador (incrementar ou decrementar )


while ( condição ) {
    processamento quando for verdadeiro
    contador ++ ou contador -- 
}



*/

$contador = 10 ; 

while($contador >= 0){
    echo "o valor é  : $contador <br> <br> ";
    $contador -- ;
}

$contador = 0 ;
while($contador <= 10){
    echo "o valor é : $contador <br>";
    $contador ++;
}



?>