<?php
include '../config.php';
$admin=new Admin();

if(isset($_SESSION["u_id"])) {
    session_destroy();
    unset($_SESSION['u_id']);
    header('Location:../login.php');
}else {
    header('Location:../index.php');
}
?>