<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "realmofheroes"
);

if($conn -> connect_error){
    die("Connection failed: " . $conn  -> connect_error);
}
?>

<!-- Database connection through PHP -->