<?php
include '../../config.php';
$admin=new Admin();

if(isset($_SESSION["id"])) {
    session_destroy();
    unset($_SESSION['id']);
    header('Location:../login.php');
}else {
    header('Location:../index.php');
}
?>