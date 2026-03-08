<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet"/>
    <style>
        .center-button {
            display: flex;
            justify-content: center;
        }
    </style>
</head>
<body>
<?php
$id = $_GET['ID'];
include "connection.php";
$record = mysqli_query($con, "select * from product_list where pid=$id");
$row = mysqli_fetch_array($record);
?>
<div class="container">
    <div class="row">
        <div class="col-md-4 m-auto border border-primary mt-3">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <p class="text-center fw-bold fs-3">Product Update:</p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Product Name:</label>
                    <input type="text" value="<?php echo $row['pname'] ?>" name="Pname" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Product Price:</label>
                    <input type="text" value="<?php echo $row['pprice'] ?>" name="Pprice" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Add Product Image:</label>
                    <input type="file" name="Pimage" class="form-control">
                    <img src="<?php echo $row['pimage'] ?>" style='height:100px'>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Page Category</label>
                    <select class="form-select" name="Pcategory">
                        <option value="Home" <?php if($row['pcatogery'] == 'Home') echo 'selected'; ?>>Home</option>
                        <option value="Toys" <?php if($row['pcatogery'] == 'Toys') echo 'selected'; ?>>Toys</option>
                        <option value="Household" <?php if($row['pcatogery'] == 'Household') echo 'selected'; ?>>Household</option>
                        <option value="CleaningProduct" <?php if($row['pcatogery'] == 'CleaningProduct') echo 'selected'; ?>>CleaningProduct</option>
                        <option value="Gift" <?php if($row['pcatogery'] == 'Gift') echo 'selected'; ?>>Gift</option>
                        <option value="Hotel" <?php if($row['pcatogery'] == 'Hotel') echo 'selected'; ?>>Hotel</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Add Description:</label>
                    <input type="text" name="Pdes" class="form-control">
                    <img src="<?php echo $row['pdescription'] ?>" style='height:100px'>
                </div>
                <input type="hidden" name="id" value="<?php echo $row['pid'] ?>">
                <button name="update" class="bg-primary fs-4 fw-bold my-3 form-control">Update</button>
            </form>
        </div>
    </div>
</div>
<?php
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $product_name = $_POST['Pname'];
    $product_price = $_POST['Pprice'];
    $product_image = $_FILES['Pimage'];
    $image_loc = $_FILES['Pimage']['tmp_name'];
    $image_name = $_FILES['Pimage']['name'];
    $image_des = "uploadimg/" . $image_name;
    move_uploaded_file($image_loc, "uploadimg/" . $image_name);
    $product_category = $_POST['Pcategory'];
    $product_des=$_POST['Pdes'];
    
    include "connection.php";

    mysqli_query($con, "UPDATE `product_list` SET `pname`='$product_name', `pprice`='$product_price',
    `pimage`='$image_des', `pcatogery`='$product_category',`pdescription`='$product_des' WHERE pid=$id");
    
    header("location:index.php");
}
?>
</body> 
</html>
