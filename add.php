<?php
include 'config.php';

if(isset($_POST['task'])){
    $task = $_POST['task'];

    $sql = "INSERT INTO todos (task) VALUES ('$task')";
    $conn->query($sql);
}

header("Location: index.php");
?>