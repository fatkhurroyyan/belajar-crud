<?php
include_once("config.php");

$id = $_GET['id'];

$result = mysqli_query($con, "DELETE FROM pengguna WHERE id=$id");

header("Location:index.php");
?>
