<?php
// Algoritmo de ordenamiento Merge Sort aplicado a una lista de palabras
// Este script ordena alfabéticamente una lista de palabras, ignorando mayúsculas y minúsculas

/**
 * Ordena una lista de palabras alfabéticamente usando Merge Sort.
 * La comparación ignora mayúsculas y minúsculas.
 *
 * @param array $arr Referencia al arreglo de palabras a ordenar
 */
function mergeSort(&$arr) {
    // Si la lista tiene 1 o 0 elementos, ya está ordenada
    if(count($arr) <= 1) return;
    // Dividir la lista en dos mitades
    $mid = intval(count($arr) / 2);
    $left = array_slice($arr, 0, $mid);
    $right = array_slice($arr, $mid);
    // Ordenar recursivamente cada mitad
    mergeSort($left);
    mergeSort($right);
    // Fusionar las dos mitades ordenadas
    $arr = merge($left, $right);
}

/**
 * Fusiona dos subarreglos ordenados en uno solo, comparando alfabéticamente.
 *
 * @param array $left Subarreglo izquierdo
 * @param array $right Subarreglo derecho
 * @return array Subarreglo fusionado y ordenado
 */
function merge($left, $right) {
    $result = [];
    // Comparar elementos de ambos subarreglos y fusionar
    while(count($left) > 0 && count($right) > 0) {
        if(strtolower($left[0]) < strtolower($right[0])) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }
    // Agregar los elementos restantes de cada subarreglo
    return array_merge($result, $left, $right);
}

// Lista de palabras a ordenar
$palabras = ["Manzana", "pera", "Guineo", "uva", "matazano", "mango"];

// Mostrar la lista original
echo "Lista original de palabras: ";
print_r($palabras);

// Ordenar la lista usando Merge Sort
mergeSort($palabras);

// Mostrar la lista ordenada
echo "Lista ordenada (alfabéticamente): ";
print_r($palabras);
?>
