<?php
require "../config.php";

// Helper function
function check($label, $condition) {
    echo $label . ": " . ($condition ? "PASS" : "ERROR") . "<br>";
}

$today = date("Y-m-d");

$tests = [
    "Extreme Min" => "1900-01-01",
    "Min - 1 (yesterday)" => date("Y-m-d", strtotime("-1 day")),
    "Min (today)" => $today,
    "Min + 1 (tomorrow)" => date("Y-m-d", strtotime("+1 day")),
    "Mid" => "2026-06-06",
    "Max - 1" => "2049-12-31",
    "Max" => "2050-01-01",
    "Max + 1" => "2100-01-01",
    "Invalid date" => "2025/13/40"
];

// Validation Rule: date must be >= today and in valid Y-m-d format
foreach ($tests as $label => $value) {

    // Check if format is valid
    $timestamp = strtotime($value);
    $validFormat = $timestamp !== false && date("Y-m-d", $timestamp) === $value;

    // Final validation (your project rule)
    $isValid = ($validFormat && $value >= $today);

    check($label, $isValid);
}
?>
