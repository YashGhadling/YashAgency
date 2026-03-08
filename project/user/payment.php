<?php
session_start();

require("config.php");
require("connection.php");

if(isset($_SESSION['oid'])) {
    $oid = $_SESSION['oid'];

    $query = "SELECT oid, total_amount FROM orderss where oid='$oid'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $amount = $row['total_amount'] * 100;
    } else {
        $amount = 0; 
    }
} else {
    
    $amount = 0;
}
?>
<form action="submit.php" method="POST">
    <script src="https://checkout.stripe.com/checkout.js" class="stripe-button"
      data-key="<?php echo $publishablekey?>"
      data-amount="<?php echo $amount?>"
      data-name="Yash_Agency"
      data-description="Online Payment"
      data-image="https://logowik.com/content/uploads/images/panda3013.logowik.com.webp"
      data-currency="INR"
      
      >
       </script>
</form>
