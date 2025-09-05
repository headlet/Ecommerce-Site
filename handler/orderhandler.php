<?php
session_start();

include("../partials/connect.php");
include("customersession.php");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if(isset($_POST['place_order'])) {
    $customer_id = $_SESSION['customer_id'];
    
    // Map form fields to expected variables
    $address = isset($_POST['location']) ? trim($_POST['location']) : '';
    $phone = isset($_POST['contact']) ? trim($_POST['contact']) : '';
    $total_price = isset($_POST['total']) ? (float)$_POST['total'] : 0;

    // Basic validation
    if (empty($address) || empty($phone) || $total_price <= 0) {
        // Redirect with error message (consider adding specific error details)
        header('Location: ../checkout.php?error=Missing required order details or invalid total price');
        exit();
    }

    // Start a database transaction
    $conn->begin_transaction();

    try {
        // Insert into orders table using prepared statement
        $sql_order = "INSERT INTO orders (customer_id, address, phone, total) VALUES (?, ?, ?, ?)";
        $stmt_order = $conn->prepare($sql_order);
        
        if (!$stmt_order) {
             throw new Exception("Order SQL prepare failed: " . $conn->error);
        }
        
        $stmt_order->bind_param("issi", $customer_id, $address, $phone, $total_price);
        
        if(!$stmt_order->execute()) {
            throw new Exception("Order execute failed: " . $stmt_order->error);
        }
        
        $order_id = $conn->insert_id; // Get the generated order ID
        
        // --- Handle Order Details (from cart) ---
        // This part needs to iterate through the items in the $_SESSION['cart']
        // The current implementation in the original code seems incomplete or mixed with single product order.
        // I will add a placeholder for iterating through the cart.
        
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            $sql_detail = "INSERT INTO order_details (order_id, product_id, quantity) VALUES (?, ?, ?)";
            $stmt_detail = $conn->prepare($sql_detail);
            
             if (!$stmt_detail) {
                 throw new Exception("Order detail SQL prepare failed: " . $conn->error);
            }

            foreach ($_SESSION['cart'] as $item) {
                // Assuming item has 'item_id' and 'quantity' keys
                $product_id = $item['item_id'];
                $quantity = $item['quantity'];
                
                 $stmt_detail->bind_param("iii", $order_id, $product_id, $quantity);
                 if(!$stmt_detail->execute()) {
                     throw new Exception("Order detail execute failed for product " . $product_id . ": " . $stmt_detail->error);
                 }
            }
             $stmt_detail->close();
        } elseif (isset($_POST['product_id']) && isset($_POST['quantity'])) {
            // Single product order (Buy Now)
            $product_id = (int)$_POST['product_id'];
            $quantity = (int)$_POST['quantity'];
            if ($product_id > 0 && $quantity > 0) {
                $sql_detail = "INSERT INTO order_details (order_id, product_id, quantity) VALUES (?, ?, ?)";
                $stmt_detail = $conn->prepare($sql_detail);
                if (!$stmt_detail) {
                    throw new Exception("Order detail SQL prepare failed: " . $conn->error);
                }
                $stmt_detail->bind_param("iii", $order_id, $product_id, $quantity);
                if(!$stmt_detail->execute()) {
                    throw new Exception("Order detail execute failed for product " . $product_id . ": " . $stmt_detail->error);
                }
                $stmt_detail->close();
            } else {
                throw new Exception("Invalid product or quantity for direct order.");
            }
        } else {
            // Handle case where cart is empty but an order was attempted
             throw new Exception("Cannot place order with an empty cart.");
        }

        // Commit the transaction
        $conn->commit();
        
        // Clear the cart after successful order
        unset($_SESSION['cart']);

        // Prepare order array for notification
        $order = [
            'customer_id' => $customer_id,
            'location' => $address,
            'contact' => $phone,
            'total' => $total_price,
            'payment_status' => 'Cash on Delivery',
            'items' => []
        ];
        foreach ($_SESSION['cart'] as $item) { // Re-fetch cart items for notification
            $order['items'][] = [
                'product_id' => $item['item_id'],
                'quantity' => $item['quantity']
            ];
        }
        // Send admin notification (local smtp4dev)
        mail('admin@example.com', 'New Order Placed', 'A new order has been placed. Check your admin panel for details.', 'From: phpstore@example.com');
        
        // Show success message on the same page
        $_SESSION['order_success'] = 'Thank you! Your order has been placed successfully. Please prepare the payment upon delivery. We will contact you soon with delivery details.';
        header('Location: ../order-confirmation.php?success=Thank you! Your order has been placed successfully. Please prepare the payment upon delivery. We will contact you soon with delivery details.');
        exit();

    } catch (Exception $e) {
        // Rollback the transaction on error
        $conn->rollback();
        error_log("Order placement failed: " . $e->getMessage()); // Log the error for debugging
        // Redirect to checkout page with error message
        header('Location: ../checkout.php?error=Failed to place order: ' . urlencode($e->getMessage()));
        exit();
    }
    
} else {
     // Handle cases where the script is accessed without POST data
     header('Location: ../index.php'); // Redirect to index if not a POST request
     exit();
}

?>