<?php
session_start();

$qty = $_POST['quantity'];

if(isset($_POST['update'])){
    // Check if item exists in cart
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $key=>$value){
            if($value['item_name']==$_POST['item_name']){
                $_SESSION['cart'][$key]['quantity']=$qty;
                
                // Check source and redirect accordingly
                $redirect_url = '../cart.php';
                if(isset($_POST['source']) && $_POST['source'] === 'checkout') {
                    $redirect_url = '../checkout.php';
                    if(isset($_GET['product_id'])) {
                        $redirect_url .= '?product_id=' . $_GET['product_id'];
                    }
                }
                
                echo "<script>setTimeout(function(){alert('Cart updated')},100);
                        window.location.href='$redirect_url';
                </script>";
                exit();
            }
        }
    }
    
    // If not in cart, redirect back to checkout (for single product orders)
    echo "<script>setTimeout(function(){alert('Quantity updated')},100);
            window.location.href='../checkout.php" . (isset($_GET['product_id']) ? '?product_id=' . $_GET['product_id'] : '') . "';
    </script>";
}
?> 