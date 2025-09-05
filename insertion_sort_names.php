<?php
// Insertion Sort para nombres en PHP

function insertionSort(&$arr) {
    // Se ordena ignorando mayúsculas y minúsculas
    $n = count($arr);
    for ($i = 1; $i < $n; $i++) {
        $key = $arr[$i];
        $j = $i - 1;
        while ($j >= 0 && strtolower($arr[$j]) > strtolower($key)) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }
        $arr[$j + 1] = $key;
    }
}

$nombres = ["Carlos", "Oscar", "Beatriz", "daniel", "Analuz", "matt"];
echo "Lista ingresada: ";
print_r($nombres);
insertionSort($nombres);
echo "Lista ya ordenada (alfabéticamente): ";
print_r($nombres);
?>
