<?php
session_start();
include("../db.php");

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int) $_GET["id"];

$sql = "DELETE FROM events WHERE id = $id";

mysqli_query($conn, $sql);

header("Location: dashboard.php");
exit();
?>