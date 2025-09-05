<?php
session_start();

if(isset($_POST['remove'])){
    // Check if item exists in cart
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $key=>$value){
            if($value['item_name']==$_POST['item_name']){
                unset($_SESSION['cart'][$key]); //unset only the key i.e. product to be removed
                $_SESSION['cart']=array_values($_SESSION['cart']); //array_values() rearranges items after deletion
                
                // Check source and redirect accordingly
                $redirect_url = '../cart.php';
                if(isset($_POST['source']) && $_POST['source'] === 'checkout') {
                    $redirect_url = '../checkout.php';
                    if(isset($_GET['product_id'])) {
                        $redirect_url .= '?product_id=' . $_GET['product_id'];
                    }
                }
                
                echo "<script>setTimeout(function(){alert('Item removed')},100);
                        window.location.href='$redirect_url';
                </script>";
                exit();
            }
        }
    }
    
    // If not in cart, redirect back to checkout (for single product orders)
    echo "<script>setTimeout(function(){alert('Item removed')},100);
            window.location.href='../checkout.php';
    </script>";
}
?> 