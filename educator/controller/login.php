<?php
include '../../config.php';
$admin=new Admin();

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=md5($_POST['password']);

    $st=$admin->ret("select * from `educators` where `email`='$email' and `password`='$password'");
    $row=$st->fetch(PDO::FETCH_ASSOC);
    $count=$st->rowCount();
    if($count>0){
        $_SESSION['id']=$row['id'];
        $_SESSION['name']=$row['name'];
       
        echo "<script>
        alert('Educator Login Successfull');
        window.location.href='../index.php';
        </script>";
    }else{
        echo "<script>
        alert('Educator Login Failed');
        window.location.href='../login.php';
        </script>";
    }
}
?>
   