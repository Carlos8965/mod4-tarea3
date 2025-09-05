<?php
// Bubble Sort descendente en PHP

function bubbleSortDesc(&$arr) {
    // Ordena de forma orden descendente
    $n = count($arr);
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] < $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
}

$numeros = [51, -12, 9, 01, 15, -2, 0, 3];
echo "Lista original: ";
print_r($numeros);
bubbleSortDesc($numeros);
echo "Lista ordenada (de manera descendente): ";
print_r($numeros);
?>
