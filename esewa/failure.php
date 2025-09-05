<?php
session_start();
$_SESSION['error'] = 'eSewa payment was cancelled or failed.';
header('Location: ../checkout.php?error=esewa');
exit(); 