<?php
include "../user/connection.php";
require_once('fpdf.php');

function getCount($table) {
    global $con;
    $query = "SELECT COUNT(*) AS count FROM $table";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['count'];
}

$productCount = getCount('product_list');
$userCount = getCount('users');
$feedbackCount = getCount('feedback');
$orderCount = getCount('orderss');

function generatePDF($fromDate, $toDate) {
    global $con;
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, 'Order Placed From ' . $fromDate . ' To ' . $toDate, 0, 1, 'C');

    $query = "SELECT u.user_name, u.email, o.date, o.total_amount FROM users AS u INNER JOIN orderss AS o ON u.user_id = o.uid WHERE o.date BETWEEN '$fromDate' AND '$toDate'";
    $result = mysqli_query($con, $query);

    $serial = 1;

    $pdf->Cell(15, 10, 'Sr. No', 1, 0, 'C');
    $pdf->Cell(45, 10, 'User Name', 1, 0, 'C');
    $pdf->Cell(60, 10, 'Email', 1, 0, 'C');
    $pdf->Cell(40, 10, 'Date', 1, 0, 'C');
    $pdf->Cell(35, 10, 'Total Amount', 1, 1, 'C');

    $totalAmount = 0; 
    if(mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $pdf->Cell(15, 10, $serial, 1, 0, 'C');
            $pdf->Cell(45, 10, $row['user_name'], 1, 0, 'C');
            $pdf->Cell(60, 10, $row['email'], 1, 0, 'C');
            $pdf->Cell(40, 10, $row['date'], 1, 0, 'C');
            $pdf->Cell(35, 10, $row['total_amount'], 1, 1, 'C');
            $totalAmount += $row['total_amount'];
            $serial++; 
        }
    } else {
        echo "<script>
        alert('No data found between $fromDate and $toDate');
        window.location.href='store.php';
        </script>";
    }


    $pdf->Cell(160, 10, 'Total Amount', 1, 0, 'R');
    $pdf->Cell(35, 10, $totalAmount, 1, 1, 'C');

    $pdf->Output();
}

if(isset($_POST['generate'])) {
    if(isset($_POST['fromDate']) && isset($_POST['toDate'])) {
        $fromDate = $_POST['fromDate'];
        $toDate = $_POST['toDate'];
        generatePDF($fromDate, $toDate);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }

        .navbar {
            background-color: #007bff; 
        }

        .navbar-brand {
            font-size: 1.5rem;
        }

        .navbar-text {
            color: #ffffff;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 250px;
            background-color: #007bff; 
            color: #ffffff;
            padding-top: 60px;
            transition: all 0.3s;
        }

        .sidebar .nav-link {
            color: #ffffff;
        }

        .sidebar .nav-link:hover {
            background-color: #0056b3;
        }

        .sidebar .active {
            background-color: #0056b3; 
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .sidebar-heading {
            padding: 10px 20px;
            font-size: 1.2rem;
        }
        
        .sidebar-divider {
            margin: 20px 0;
            border-top: 1px solid rgba(255,255,255,0.2);
        }
        
        #search-form {
            display: none;
        }
        
    </style>
</head>

<body>
   
    <?php
        session_start();
        if(!$_SESSION['admin']) {
            header("location:form/login.php");
        }
    ?>

   
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
            </a>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <span class="navbar-text">
                            <i class="bi bi-person-check"></i>
                            Hello, <?php echo $_SESSION['admin'];?> |
                            <a href="#">
                                <i class="bi bi-calendar"></i>
                                <?php
                                $Today = date('l, F d, Y');
                                echo $Today,"|" ;
                                ?>
                            </a>
                            <a href="form/logout.php">
                                <i class="bi bi-box-arrow-right "></i> Logout |
                            </a>
                           
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    
    <nav id="sidebar" class="sidebar">
        <div class="sidebar-heading text-center">
            Admin Dashboard
        </div>
        <div class="sidebar-divider"></div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="#"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../admin/product/index.php"> <i class="fas fa-plus-circle"></i></i>Add Post</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../admin/user/index.php"><i class="fas fa-users me-2"></i>Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../admin/user/feedback.php"> <i class="fas fa-comment"></i>Feedback</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" id="show-search"><i class="fas fa-chart-line me-2"></i>Reports</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="..\user\index.php"> <i class="fas fa-shopping-cart" ></i>UserPanel</a>
            </li>
        </ul>
    </nav>

    
    <div class="main-content">
        <br>
        <br>
        <br>
        <div class="row">
            <div class="col-md-3">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $productCount; ?></h5>
                        <p class="card-text">Products <i class="fas fa-box"></i></p>
                    </div>
                </div>
           
                </div>
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $userCount; ?></h5>
                        <p class="card-text">Users <i class="fas fa-users"></i></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $feedbackCount; ?></h5>
                        <p class="card-text">Feedback <i class="fas fa-comment"></i></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $orderCount; ?></h5>
                        <p class="card-text">Orders <i class="fas fa-shopping-cart"></i></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <br>
    <br>
    <br>
    
    <div id="search-form" class="container-fluid">
    <br>
    <br>
    <br>
    <form method="post">
        <div class="row">
        <div class="col-md-2">
    </div>
            <div class="col-md-4">
                <input type="date" class="form-control" name="fromDate" placeholder="From..." required>
            </div>
            <div class="col-md-4">
                <input type="date" class="form-control" name="toDate" placeholder="To..." required>
            </div>
            <center>
                <button type="submit" class="btn btn-primary mt-3" name="generate">Generate</button>
            </center>
            </div>
        </div>
    </form>
</div>


<?php
if(isset($_POST['generate'])) {
    if(isset($_POST['fromDate']) && isset($_POST['toDate'])) {
        $fromDate = $_POST['fromDate'];
        $toDate = $_POST['toDate'];

        $query = "SELECT u.user_id, u.user_name, u.email, o.date, o.total_amount FROM orderss AS o INNER JOIN users AS u WHERE o.date BETWEEN '$fromDate' AND '$toDate'";

        $result = mysqli_query($con, $query);

        if(mysqli_num_rows($result) > 0) {
            echo "<div class='container'>";
        
            echo "<h3>Order placed Between $fromDate and $toDate</h3>";
            echo "<table class='table'>";
            echo "<thead>
                  <tr><th>Serial No</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th> Date</th>
                  <th> Total Amount</th>
            </tr></thead>";
            echo "<tbody>";
            $sr = 1; 
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$sr."</td>"; 
                echo "<td>".$row['user_name']."</td>";
                echo "<td>".$row['email']."</td>";
                echo "<td>".$row['date']."</td>";
                echo "<td>".$row['total_amount']."</td>";
                echo "</tr>";
                $sr++;
            }
            echo "</tbody></table>";
            echo "</div>";
        } else {
            echo "<div class='container'>";
            echo "<p>No order placed between $fromDate and $toDate</p>";
            echo "</div>";
        }
    } else {
        echo "<div class='container'>";
        echo "<p>Please select both 'From' and 'To' dates.</p>";
        echo "</div>";
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
<script>
    document.getElementById('show-search').addEventListener('click', function() {
        document.querySelector('.main-content').style.display = 'none';
        document.getElementById('search-form').style.display = 'block';
    });

  
</script>
</body>
</html>
