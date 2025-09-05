<?php
// Merge Sort para palabras en PHP
//funcion principal de Merge Sort
function mergeSort(&$arr) {
    // Ordena alfabéticamente, ignorando mayúsculas y minúsculas
    if(count($arr) <= 1) return;
    $mid = intval(count($arr) / 2);
    $left = array_slice($arr, 0, $mid);
    $right = array_slice($arr, $mid);
    mergeSort($left);
    mergeSort($right);
    $arr = merge($left, $right);
}
// Función auxiliar para fusionar dos subarrays
function merge($left, $right) {
    $result = [];
    while(count($left) > 0 && count($right) > 0) {
        if(strtolower($left[0]) < strtolower($right[0])) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }
    return array_merge($result, $left, $right);
}

$palabras = ["Manzana", "pera", "Guineo", "uva", "matazano", "mango"];
echo "Lista original de palabras: ";
print_r($palabras);
mergeSort($palabras);
echo "Lista ordenada (alfabéticamente): ";
print_r($palabras);
?>
