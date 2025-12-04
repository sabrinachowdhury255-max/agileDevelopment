<?php
require "../config.php";

// Helper function
function check($label, $condition) {
    echo $label . ": " . ($condition ? "PASS" : "ERROR") . "<br>";
}

$tests = [
    "Min (0.00)" => 0.00,
    "Min + 1 (0.01)" => 0.01,
    "Mid (5.00)" => 5.00,
    "Max - 1 (9.99)" => 9.99,
    "Max (10.00)" => 10.00,
    "Max + 1 (10.01)" => 10.01,
    "Extreme Max (9999.99)" => 9999.99,
    "Invalid (string)" => "high"
];

// Validation rule: numeric AND between 0 and 10 inclusive
foreach ($tests as $label => $value) {
    $isValid = (is_numeric($value) && $value >= 0 && $value <= 10);
    check($label, $isValid);
}
?>
