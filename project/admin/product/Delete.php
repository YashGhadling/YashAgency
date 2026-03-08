<?php
$id=$_GET['ID'];
include "connection.php";
mysqli_query($con,"DELETE FROM `product_list` WHERE pid = $id ");
header("location:index.php");
?>