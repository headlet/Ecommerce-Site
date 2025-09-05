<?php
session_start();
if (!isset($_SESSION['pending_order'])) {
    $_SESSION['error'] = 'No pending order found.';
    header('Location: ../checkout.php');
    exit();
}
$order = $_SESSION['pending_order'];

// eSewa config
$esewa_secret = '8gBm/:&EnhH.1/q'; // Sandbox secret
$product_code = 'EPAYTEST';
$amount = number_format($order['total'], 2, '.', '');
$transaction_uuid = 'txn_' . time() . '_' . rand(1000,9999);
$success_url = 'http://localhost/phpstore/esewa/success.php';
$failure_url = 'http://localhost/phpstore/esewa/failure.php';

// Save transaction UUID for later verification
$_SESSION['pending_order']['transaction_uuid'] = $transaction_uuid;

// Generate signature
$signed_field_names = 'total_amount,transaction_uuid,product_code';
$message = "total_amount=$amount,transaction_uuid=$transaction_uuid,product_code=$product_code";
$signature = base64_encode(hash_hmac('sha256', $message, $esewa_secret, true));

// Redirect to eSewa with POST
?>
<form id="esewaPayForm" action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
    <input type="hidden" name="amount" value="<?= htmlspecialchars($amount) ?>">
    <input type="hidden" name="tax_amount" value="0">
    <input type="hidden" name="total_amount" value="<?= htmlspecialchars($amount) ?>">
    <input type="hidden" name="transaction_uuid" value="<?= htmlspecialchars($transaction_uuid) ?>">
    <input type="hidden" name="product_code" value="<?= htmlspecialchars($product_code) ?>">
    <input type="hidden" name="product_service_charge" value="0">
    <input type="hidden" name="product_delivery_charge" value="0">
    <input type="hidden" name="success_url" value="<?= htmlspecialchars($success_url) ?>">
    <input type="hidden" name="failure_url" value="<?= htmlspecialchars($failure_url) ?>">
    <input type="hidden" name="signed_field_names" value="<?= $signed_field_names ?>">
    <input type="hidden" name="signature" value="<?= htmlspecialchars($signature) ?>">
</form>
<script>document.getElementById('esewaPayForm').submit();</script> 