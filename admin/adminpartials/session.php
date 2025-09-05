<?php
session_start();

if(empty($_SESSION['admin_id'])){
    header('location:../login.php');
    exit();
}

?>