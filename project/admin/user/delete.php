<?php
$id=$_GET['ID'];
include "connection.php";
mysqli_query($con,"DELETE FROM `users` WHERE user_id = $id ");
header("location:index.php");
?>