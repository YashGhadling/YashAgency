<?php
session_start();
if(isset($_SESSION['user'])) {
    include "connection.php"; 
    $id = $_SESSION['user']['user_id'];
    $grandTotal = 0;
    

   $res = mysqli_query($con, "SELECT * FROM bill WHERE uid='$id'");
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    <title>Billing</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1, h2, h3 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .total {
            font-weight: bold;
        }
        .btn {
            padding: 8px 20px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #545b62;
        }
    </style>
</head>
<body>
    <?php
      $id = $_SESSION['user']['user_id'];
      $record = mysqli_query($con, "SELECT * FROM users WHERE user_id='$id'");
      $row = mysqli_fetch_array($record);
      $orderQuery = mysqli_query($con, "SELECT oid FROM orderss WHERE uid='$id' ORDER BY oid DESC LIMIT 1");
  $orderRow = mysqli_fetch_array($orderQuery);
  

    ?>
    <div class="container">
        <h1>Billing Invoice</h1>
        <p><strong>ID:</strong><?php  echo $orderRow['oid']; ?></p>

        <p><strong>Date:</strong> <?php echo date("d-m-Y"); ?></p>
        <p><strong>Customer Name:</strong><?php echo $row['user_name']; ?></p>
        <p><strong>Shipping Address:</strong><?php echo $row['address'] ?></p>
        
        <div class="container"> 
            <div class="row">
                <div >
                    <h1 class='text-danger'> Order Details </h1>
                </div>
                <div >
                    <table >
                        <thead>
                            <tr>
                                <th scope="col">Product Name</th>
                                <th scope="col">Product Price</th>
                                <th scope="col">Product Quantity</th>
                                <th scope="col">Total Price</th>
                            </tr>
                        </thead>
                        <tbody >
                            <?php
                            while ($row= mysqli_fetch_assoc($res))
                            {
                                $total = (float)$row['pprice'] * (int)$row['pquantity'];
                                $grandTotal += $total; 
                              
                                echo "
                                <tr>
                                    <td>".$row['pname']."</td>
                                    <td>".$row['pprice']."</td>
                                    <td>".$row['pquantity']."</td>
                                    <td>".$row['tprice']."</td>
                                </tr>";
                            }
                            ?>
                            <tr>
                                <td colspan="3" class="total">Total:</td>
                                <td class="total"><?php echo $grandTotal;?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div class="col-6"> 
            <button class="btn btn-secondary" onclick="window.print()">Print Invoice</button>
            <button class="btn btn-secondary " ><a href="index.php" class="text-decoration-none">Home</button>
        
        </div>
       
</body>
</html>
<?php
} else {
    header("Location:login.php");
    exit;
}
?>
