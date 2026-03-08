<?php
function fib(int $n): int {
    if ($n <= 1) return $n;
    $a = 0; $b = 1;
    for ($i = 2; $i <= $n; $i++) {
        [$a, $b] = [$b, $a + $b];
    }
    return $b;
}

// Test
echo fib(2) . "\n";  // Output: 1
echo fib(3) . "\n";  // Output: 2
echo fib(4) . "\n";  // Output: 3
?>