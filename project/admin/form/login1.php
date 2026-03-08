<?php
$dbhost= "localhost:3307";
$dbuser= "root";
$dbpass= "";
$dbname= "yash_agency";

$con=mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
$name=$_POST['uname'];
$pass=$_POST['pass'];

$result=mysqli_query($con , " SELECT * FROM `admin` WHERE username = '$name' AND  password ='$pass' ");

session_start();
if(mysqli_num_rows($result))
{
    $_SESSION['admin'] =$name;
    echo"
    <script>
    alert('Login successfully');
    window.location.href='../store.php';
    </script>";
}
else
{

    echo"
    <script>
    alert('Invalid UserName and Password');
    window.location.href='login.php';
    </script>";
}
?>