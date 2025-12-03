<?php
$num = 1;
$soma = 0;

while ($num <= 20) {
    if ($num % 2 == 0) {
        $soma = $soma + $num;
    }
    $num++;
}

echo "Soma dos pares: $soma";
?>
