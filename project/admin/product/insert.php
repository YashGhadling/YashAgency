<?php

if(isset($_POST['submit']))
{
    include("connection.php");
    $product_name =$_POST['Pname'];
    $product_price =$_POST['Pprice'];
    $product_image =$_FILES['Pimage'];
    $image_loc =$_FILES['Pimage']['tmp_name'];
    $image_name =$_FILES['Pimage']['name']; 
    $image_des="uploadimg/".$image_name; 
    move_uploaded_file($image_loc, "uploadimg/".$image_name);
    $product_category =$_POST['Pages'];
    $product_des =$_POST['Pdes'];
    
mysqli_query($con,"INSERT INTO `product_list`( `pname`, `pprice`, `pimage`, `pcatogery`, `pdescription`)
 VALUES ('$product_name','$product_price','$image_des','$product_category','$product_des')");
}
?>

