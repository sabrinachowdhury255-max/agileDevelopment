<?php
require "../config.php";

// Helper function
function check($label, $condition) {
    echo $label . ": " . ($condition ? "PASS" : "ERROR") . "<br>";
}

$tests = [
    "Min - 1 (empty)" => "",
    "Min (1 char)" => "A",
    "Min + 1 (2 chars)" => "AB",
    "Mid (50 chars)" => str_repeat("A", 50),
    "Max - 1 (99 chars)" => str_repeat("A", 99),
    "Max (100 chars)" => str_repeat("A", 100),
    "Max + 1 (101 chars)" => str_repeat("A", 101),
    "Extreme Max (500 chars)" => str_repeat("A", 500),
    "Invalid (numbers only)" => "12345"
];

// Validation rule: text length must be between 1 and 100 chars
foreach ($tests as $label => $value) {
    $length = strlen($value);
    $isValid = ($length >= 1 && $length <= 100);
    check($label, $isValid);
}
?>
