<?php
$base = 3;
$expoente = 4;
$cont = 1;
$resultado = 0;

while ($cont <= $expoente) {
    $resultado = $resultado * $base;
    $cont++;
}

echo "3 elevado a 4 = $resultado";
?>
