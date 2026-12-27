<?php

$con = new mysqli(
    "localhost",
    "root",
    "",
    "bunnystone"
);

if ($con->connect_error) {
    die("Adatbázis kapcsolódási hiba: " . $con->connect_error);
}

$con->set_charset("utf8mb4");
$con->select_db("bunnystone");
