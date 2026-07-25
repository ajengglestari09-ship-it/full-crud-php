<?php

$db = mysqli_connect("localhost", "root", "", "crud-php");

if (!$db) {
    echo "Gagal terhubung ke database: " . mysqli_connect_error();
}