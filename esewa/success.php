<?php
session_start();
include("../partials/connect.php");

// eSewa secret key (sandbox)
define('ESEWA_SECRET', '8gBm/:&EnhH.1/q');
define('ESEWA_PRODUCT_CODE', 'EPAYTEST');

// Helper: HMAC-SHA256 and base64 encode
function esewa_signature($message, $secret) {
    return base64_encode(hash_hmac('sha256', $message, $secret, true));
}

// Helper: Verify signature from eSewa
function verify_esewa_signature($data, $secret) {
    if (!isset($data['signed_field_names']) || !isset($data['signature'])) return false;
    $fields = explode(',', $data['signed_field_names']);
    $message = [];
    foreach ($fields as $field) {
        if (isset($data[$field])) {
            $message[] = $field . '=' . $data[$field];
        }
    }
    $message_str = implode(',', $message);
    $expected_signature = esewa_signature($message_str, $secret);
    return hash_equals($expected_signature, $data['signature']);
}

// Helper: Call eSewa status API
function esewa_status_api($transaction_uuid, $total_amount, $product_code = 'EPAYTEST') {
    $url = "https://rc-epay.esewa.com.np/api/epay/transaction/status/?product_code=" . urlencode($product_code)
        . "&transaction_uuid=" . urlencode($transaction_uuid)
        . "&total_amount=" . urlencode($total_amount);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $response_body = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);

    $decoded_response = null;
    if ($response_body) {
        $decoded_response = json_decode($response_body, true);
    }

    return [
        'http_code' => $http_code,
        'response' => $decoded_response,
        'curl_error' => $curl_error
    ];
}

// Accept both POST and GET from eSewa
$request_data = $_POST ?: $_GET;
$data = null;

// The actual transaction details are inside the 'data' parameter, which is base64 encoded
if (isset($request_data['data'])) {
    $decoded_data = json_decode(base64_decode($request_data['data']), true);
    if ($decoded_data) {
        // Use the decoded data for verification
        $data = $decoded_data;
    }
} else {
    // Fallback for other potential response formats
    $data = $request_data;
}

$status = 'FAILED';
$message = '';
$verified = false;
$api_status = null;
$last_api_result = null;

if ($data) {
    // 1. Verify signature
    $verified = verify_esewa_signature($data, ESEWA_SECRET);

    // 2. Check status field from redirect
    if ($verified && isset($data['status']) && $data['status'] === 'COMPLETE') {
        // 3. Double-check with status API, with retries for delays
        $max_retries = 3;
        $retry_delay = 2; // seconds

        for ($i = 0; $i < $max_retries; $i++) {
            $last_api_result = esewa_status_api(
                $data['transaction_uuid'],
                $data['total_amount'],
                $data['product_code'] ?? 'EPAYTEST'
            );
            $api_status = $last_api_result['response'];

            if ($last_api_result['http_code'] == 200 && $api_status && isset($api_status['status']) && $api_status['status'] === 'COMPLETE') {
                $status = 'SUCCESS';
                $message = 'Payment verified and complete after ' . ($i + 1) . ' attempt(s).';
                
                // Save order to database
                if (isset($_SESSION['pending_order'])) {
                    $order = $_SESSION['pending_order'];
                    $conn->begin_transaction();
                    try {
                        // Prepare variables for binding
                        $customer_id = $order['customer_id'];
                        $location = $order['location'];
                        $contact = $order['contact'];
                        $total = $order['total'];
                        $payment_status = $status;
                        $reference = $data['reference_id'] ?? null;

                        $sql_order = "INSERT INTO orders (customer_id, address, phone, total, payment_status, reference_id) VALUES (?, ?, ?, ?, ?, ?)";
                        $stmt_order = $conn->prepare($sql_order);
                        $stmt_order->bind_param("issdss", $customer_id, $location, $contact, $total, $payment_status, $reference);
                        $stmt_order->execute();
                        
                        $order_id_db = $conn->insert_id;
                        $sql_detail = "INSERT INTO order_details (order_id, product_id, quantity) VALUES (?, ?, ?)";
                        $stmt_detail = $conn->prepare($sql_detail);
                        
                        // Insert order details
                        foreach ($order['items'] as $item) {
                            $product_id = $item['product_id'];
                            $quantity = $item['quantity'];
                            $stmt_detail->bind_param("iii", $order_id_db, $product_id, $quantity);
                            $stmt_detail->execute();
                        }
                        
                        $stmt_detail->close();
                        $conn->commit();
                        
                        // Clear session data
                        unset($_SESSION['cart']);
                        unset($_SESSION['pending_order']);
                        
                        // Send admin notification (local smtp4dev)
                        mail('admin@example.com', 'New Order Placed', 'A new order has been placed. Check your admin panel for details.', 'From: phpstore@example.com');
                        
                        $_SESSION['order_success'] = 'Thank you! Your order has been placed and your payment via eSewa was successful. We are processing your order and will update you soon.';
                        header('Location: ../order-confirmation.php?success=esewa');
                        exit();
                    } catch (Exception $e) {
                        $conn->rollback();
                        $_SESSION['error'] = 'Order could not be saved: ' . $e->getMessage();
                        header('Location: ../checkout.php?error=esewa');
                        exit();
                    }
                }
                break; // Exit the loop on success
            }
            // If not the last attempt, wait before retrying
            if ($i < $max_retries - 1) {
                sleep($retry_delay);
            }
        }

        // If status is still not SUCCESS after all retries
        if ($status !== 'SUCCESS') {
            $status = 'PENDING';
            $message = 'Payment signature valid, but status API did not confirm completion after ' . $max_retries . ' attempts.';
        }
    } else {
        $message = $verified ? 'Payment not complete according to redirect.' : 'Signature verification failed!';
    }
} else {
    $message = 'No payment data received or data was corrupted.';
}

// If we reach here, something went wrong
$_SESSION['error'] = 'eSewa payment verification failed: ' . $message;
header('Location: ../checkout.php?error=esewa');
exit();
?> 