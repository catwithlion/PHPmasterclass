<?php
$person = [
    "first_name" => "Abebe",
    "last_name"  => "Kebede",
    "age"        => 28,
    "city"       => "Jimma"
];

// Update or add a new value
$person["email"] = "abebe@example.com";

// Output a specific detail
echo $person["first_name"] . " lives in " . $person["city"];
?>
