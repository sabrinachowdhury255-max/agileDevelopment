<?php
require "../config.php";

// Helper function
function check($label, $condition) {
    echo $label . ": " . ($condition ? "PASS" : "ERROR") . "<br>";
}

$tests = [
    "Extreme Min" => "-1:-1",
    "Min" => "00:00",
    "Min + 1" => "00:01",
    "Mid" => "12:00",
    "Max - 1" => "23:59",
    "Max (invalid)" => "24:00",
    "Max + 1 (invalid)" => "25:61",
    "Extreme Max (invalid)" => "99:99",
    "Invalid (text)" => "nighttime"
];

// Validation rule: HH:MM format AND between 00:00 and 23:59
foreach ($tests as $label => $value) {

    // Check HH:MM format
    $formatValid = preg_match("/^[0-9]{2}:[0-9]{2}$/", $value);

    // Check time range
    $rangeValid = ($value >= "00:00" && $value <= "23:59");

    $isValid = ($formatValid && $rangeValid);

    check($label, $isValid);
}
?>
