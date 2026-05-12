<?php
include_once "../conn_doc/conn.php";
if(ISSET($_POST['save'])){
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $type = $_POST['type'];
    mysqli_query($conn, "INSERT INTO users
    VALUES ('','$firstname','$lastname','$username','$password','$type')");

     echo "<script>alert(' تمت الاضافة')
        location.href='user.php';</script>";
}