<?php
// Algoritmo de ordenamiento Insertion Sort aplicado a una lista de nombres
// Este script ordena alfabéticamente una lista de nombres, ignorando mayúsculas y minúsculas

/**
 * Ordena una lista de nombres alfabéticamente usando Insertion Sort.
 * La comparación ignora mayúsculas y minúsculas.
 *
 * @param array $arr Referencia al arreglo de nombres a ordenar
 */
function insertionSort(&$arr) {
    // Obtener la cantidad de elementos en la lista
    $n = count($arr);
    // Recorrer la lista desde el segundo elemento
    for ($i = 1; $i < $n; $i++) {
        $key = $arr[$i]; // Elemento actual a insertar en la posición correcta
        $j = $i - 1;
        // Mover los elementos mayores al elemento actual una posición adelante
        while ($j >= 0 && strtolower($arr[$j]) > strtolower($key)) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }
        // Insertar el elemento actual en su posición correcta
        $arr[$j + 1] = $key;
    }
}

// Lista de nombres a ordenar
$nombres = ["Carlos", "Oscar", "Beatriz", "daniel", "Analuz", "matt"];

// Mostrar la lista original
echo "Lista ingresada: ";
print_r($nombres);

// Ordenar la lista usando Insertion Sort
insertionSort($nombres);

// Mostrar la lista ordenada
echo "Lista ya ordenada (alfabéticamente): ";
print_r($nombres);
?>
