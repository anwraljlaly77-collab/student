<?php
session_start();
include_once "../conn_doc/conn.php";
if(ISSET($_POST['login']))
{
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query=mysqli_query($conn,"SELECT * FROM `users` WHERE `username` ='$username' 
    && `password` ='$password'");
    $array = mysqli_fetch_array($query);
    $row = $query->num_rows;
    if($row>0){
        $_SESSION['users'] = $array['user_id'];
        $_SESSION['type'] = $array['type'];
        header('location: home.php');
    }else{
      echo "<script>alert('اسم المستخدم او كلمة المرور خاطئة')
        location.href='index.php';
        </script>";
    }
}
?>
