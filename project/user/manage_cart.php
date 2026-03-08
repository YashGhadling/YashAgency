<?php
include"connection.php";
session_start();

if(isset($_SESSION['user'])) {

    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    $product_name = $_POST['pname'];
    $product_price = $_POST['pprice'];
    $product_quantity = $_POST['pquantity'];

    if(isset($_POST["addcart"])) {
        $check_product = array_column($_SESSION['cart'], 'Pname');
        if(in_array($product_name, $check_product)) {
            echo "
            <script>
            alert('Item already added');
            window.location.href='index.php';
            </script>
            ";
        }  else {
            $query = mysqli_query($con,"INSERT INTO cart (uid, pname, pprice, pquantity, tprice) 
            VALUES ('{$_SESSION['user']['user_id']}', '$product_name', '$product_price', '$product_quantity', '$product_price*$product_quantity')");
           $result = mysqli_query($con, "SELECT * FROM cart WHERE uid='{$_SESSION['user']['user_id']}' AND pname='$product_name'");
           if(mysqli_num_rows($result))
    {
             $row = mysqli_fetch_assoc($result);
        
            $_SESSION['cart'][] = array(
                'cid'=>$row['c_id'],
                'Pname' => $row['pname'],
                'Pprice' => $row['pprice'],
                'Pquantity' => $row['pquantity'],
                'Ptotal' => $row['tprice']
            );
           
            header("location: mycart.php");
            exit();
        }
        }
    }
    
   
    if(isset($_POST['remove'])) {
        foreach($_SESSION['cart'] as $key => $value) {
            if($value['Pname'] === $_POST['item']) {
                unset($_SESSION['cart'][$key]);
                mysqli_query($con,"DELETE FROM cart WHERE c_id = '{$value['cid']}'");
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                header('Location: mycart.php'); 
                exit(); 
            }
        }
    }


  



    if(isset($_POST['update'])) {
        foreach($_SESSION['cart'] as $key => $value) {
            if($value['Pname'] === $_POST['item']) {
                $_SESSION['cart'][$key]['Pname'] = $product_name;
                $_SESSION['cart'][$key]['Pprice'] = $product_price;
                $_SESSION['cart'][$key]['Pquantity'] = $product_quantity;
                $_SESSION['cart'][$key]['Ptotal'] = $product_quantity * $product_price;
                
                
                $total_price = $product_quantity * $product_price;
                $cart_id = $value['cid'];
                $result = mysqli_query($con, "UPDATE cart SET pquantity='$product_quantity', tprice='$total_price' WHERE c_id = '$cart_id'");
                if (!$result) {
                 
                    echo "Error: " . mysqli_error($con);
                }
                
                header("Location: mycart.php");
                exit(); 
            }
        }
    }
} else {
    header("Location: login.php"); 
    exit(); 
}
?>


    


