<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
     rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" >
	<link rel="stylesheet"href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
 <style>
  .center-button {
    display: flex;
    justify-content: center;
  }
</style>


</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4 m-auto border border-primary mt-3">
    
<form action="insert.php" method="POST" enctype="multipart/form-data">
<div class="mb-3">
<p class="text-center fw-bold fs-3 ">Product Details:</p>    
</div>
  <div class="mb-3">
    <label  class="form-label">Product Name:</label>
    <input type="text" name="Pname" class="form-control" >
    </div>
    <div class="mb-3">
    <label  class="form-label">Product Price:</label>
    <input type="text" name="Pprice" class="form-control" >
    </div>
    <div class="mb-3">
    <label  class="form-label">Add Product Image:</label>
    <input type="file" name="Pimage"class="form-control" >
    </div>
    <div class="mb-3">
    <label  class="form-label">Select Page Categroy</label>
    <select class="form-select" name="Pages">
    <option value="Home">Home</option>
    <option value="Toys">Toys</option>
  <option value="Household">Household</option>
  <option value="CleaningProduct">CleaningProduct</option>
  <option value="Gift">Gift</option>
  <option value="Hotel">Hotel</option>
</select>
<div class="mb-3">
    <label  class="form-label">Add Description:</label>
    <input type="textarea" name="Pdes"class="form-control" >
    </div>
    </div>
    <button name="submit" class="bg-primary fs-4 fw-bold my-3 form-control">Upload</button>
   
</form>
</div>
</div>
</div>
<div class="container">
<div class="row">
<div class="col-md-8 m-auto">

<table class="table border-warning border table-hover border my-5">
<thead class=" bg-dark text-white fs-5 font-monospace text-center">
    <th>Id</th>
    <th>Name</th>
    <th>Price</th>
    <th>Image</th>
    <th>Catogery</th>
    <th>Description</th>
    <th>Update</th>
    <th>Delete</th>
</thead>
 
<tbody class="text-center">
  <?php
  include("connection.php");
  $Record = mysqli_query($con,"SELECT * FROM `product_list`");
 while ($row=mysqli_fetch_array($Record))
 {
  
  echo"
  <tr>
  <td>$row[pid]</td>
  <td>$row[pname]</td>
  <td>$row[pprice]</td>
  <td><img src='$row[pimage]'height='90px' width='200px'></td>
  <td>$row[pcatogery]</td>
  <td>$row[pdescription]</td>
  <td><a href='Update.php ? ID=$row[pid]'class='btn btn-warning'>Update</a></td>
  <td><a href='Delete.php ? ID=$row[pid]'class='btn btn-danger'>Delete</a></td>
</tr>  
  ";
 }
 ?> 
</table>
</div>
</div>
</div>
</body>
</html>