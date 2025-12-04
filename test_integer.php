<?php
require "../config.php";

// Helper to print results
function check($label, $condition) {
    echo $label . ": " . ($condition ? "PASS" : "ERROR") . "<br>";
}

// Integer values to test
$values = [
    "Extreme Min" => -999999,
    "Min - 1" => 0,
    "Min" => 1,
    "Min + 1" => 2,
    "Mid" => 50,
    "Max - 1" => 9998,
    "Max" => 9999,
    "Max + 1" => 10000,
    "Invalid (string)" => "abc"
];

foreach ($values as $label => $value) {
    $isValid = (is_numeric($value) && $value >= 1 && $value <= 9999);
    check($label, $isValid);
}
?>
