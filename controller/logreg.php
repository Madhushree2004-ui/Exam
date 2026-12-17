<?php
include '../config.php';
$admin=new Admin();

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=md5($_POST['password']);

    $st=$admin->ret("select * from `users` where `u_email`='$email' and `u_password`='$password'");
    $row=$st->fetch(PDO::FETCH_ASSOC);
    $count=$st->rowCount();
    if($count>0){
        $_SESSION['u_id']=$row['u_id'];
        $_SESSION['u_name']=$row['u_name'];
       
        echo "<script>
        alert('User Login Successfull');
        window.location.href='../index.php';
        </script>";
    }else{
        echo "<script>
        alert('User Login Failed');
        window.location.href='../login.php';
        </script>";
    }
}

if(isset($_POST['register'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=md5($_POST['password']);
    $phone=$_POST['phone'];

    $st=$admin->ret("select * from `users` where `u_email`='$email'");
    $count=$st->rowCount();
    if($count>0){
        echo "<script>
        alert('Email already exists');
        window.location.href='../login.php';
        </script>";
    }else{
        $stmt=$admin->cud("INSERT INTO `users`(`u_name`, `u_email`, `u_password`, `u_phone`) VALUES ('$name','$email','$password','$phone')","inserted");
        echo "<script>
        alert('User added successfully');
        window.location.href='../login.php';
        </script>";
    }
}



?>