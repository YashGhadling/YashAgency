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
    <h1 class="text-center my-3">Feedback</h1>
    <div class="row">
        <div class="col-md-10 mx-auto">
            <table class="table table-bordered table-hover mt-5">
                <thead class="text-center">
                <tr class="bg-primary text-white"> 
                    <th scope="col">Sr</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email ID</th>
                    <th scope="col">Message</th>
                </tr>
                </thead>
                <tbody>
                <?php
                include("connection.php");
                $Record = mysqli_query($con, "SELECT u.user_name, u.email, f.message FROM users as u INNER JOIN feedback AS f ON u.user_id = f.uid");
                $count = mysqli_num_rows($Record);
                $sr = 1;
                while ($row = mysqli_fetch_array($Record)) {
                    echo "
                        <tr>
                            <td>$sr</td>
                            <td>$row[user_name]</td>
                            <td>$row[email]</td>
                            <td>$row[message]</td>
                        </tr>";
                    $sr++;
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
