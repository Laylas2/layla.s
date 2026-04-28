<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "events_city";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");?>