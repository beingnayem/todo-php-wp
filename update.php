<?php
include 'config.php';

$id = $_GET['id'];
$status = $_GET['status'];

$conn->query("UPDATE todos SET status='$status' WHERE id=$id");

header("Location: index.php");
?>