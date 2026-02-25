<?php
function primerosPrimos(int $n): array {
    if ($n <= 0) return [];

    $primos = [];
    $num = 2;

    while (count($primos) < $n) {
        if (esPrimo($num)) {
            $primos[] = $num;
        }
        $num++;
    }

    return $primos;
}

function esPrimo(int $x): bool {
    if ($x < 2) return false;
    if ($x === 2) return true;
    if ($x % 2 === 0) return false;

    $limite = (int) floor(sqrt($x));
    for ($i = 3; $i <= $limite; $i += 2) {
        if ($x % $i === 0) return false;
    }
    return true;
}

// Ejemplo:
print_r(primerosPrimos(15));