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
<div class="container">
    <h1 class="text-center my-3">Users</h1>
    <div class="row">
        <div class="col-md-10 mx-auto">
            <table class="table table-bordered table-hover mt-5">
                <thead class="text-center">
                <tr class="bg-primary text-white"> 
                <th>Sr</th>
       <th>Name</th>
      <th>Email_ID</th>
       <th>Number</th>
      <th>Password</th>
    <th>View</th>
      <th>Delete</th>
                </tr>
                </thead>
                <tbody>
                <?php
                include("connection.php");
                $Record = mysqli_query($con, "SELECT * FROM `users`");
                $count = mysqli_num_rows($Record);
                $sr = 1;
                 
                while ($row = mysqli_fetch_array($Record)) {
                    echo "
                     <tr>
                        <td>$sr</td>
                        <td>$row[user_name]</td>
                        <td>$row[email]</td>
                        <td>$row[number]</td>
                        <td>$row[password]</td>
                        <td><a href='view.php?ID=$row[user_id]' class='btn btn-danger'>View</a></td>
                        <td><a href='delete.php?ID=$row[user_id]' class='btn btn-danger'>Delete</a></td>
                    </tr>  ";
                   $sr++; 
                     }
                     ?>
                </tbody>
            </table>
        </div>
        <div class="col-md-2 px-5 text-center mt-5">
   <h3 class="text-danger">Total</h3>
   <h1 class="bg-danger text-white"><?php echo $count ?></h1>
     </div>
    </div>
</div>
</body>
</html>

