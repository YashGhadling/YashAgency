
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
       
        .table th, .table td {
            vertical-align: middle;
        }
        .table thead th {
            background-color: #007bff; 
            color: #fff;
        }
        .table-hover tbody tr:hover {
            background-color: #e9ecef; 
        }
    </style>
</head>
<body>
<div class="container ">
    
<center><h1 class="m-auto ">Orders</h1>
    <div class="row">
        <div class="col-md-10 m-auto">
      <table class="table border-warning border table-hover border my-5">
      <thead class=" bg-dark text-white fs-5 font-monospace text-center">
      <th>Sr</th>
       <th>User Name</th>
       <th>Email</th>
       <th>Date</th>
       <th>Total Price </th>
      
      
      </thead>
      <tbody class="text-center">
  <?php
  include("connection.php");
  $id=$_GET['ID'];
  $Record = mysqli_query($con, "SELECT o.uid, u.user_name, u.email, o.total_amount,o.date FROM orderss as o INNER JOIN users as u ON u.user_id = o.uid WHERE uid = $id");
$count = mysqli_num_rows($Record);
  $sr = 1;
   while ($row = mysqli_fetch_array($Record)) {
    echo "
     <tr>
        <td>$sr</td>
        <td>$row[user_name]</td>
        <td>$row[email]</td>
        <td>$row[date]</td>
        <td>$row[total_amount]</td>
    </tr>  ";
   $sr++; 
     }
    
     ?>
 </tbody>
   </table>
  </div>
</div>

</body>
</html>


