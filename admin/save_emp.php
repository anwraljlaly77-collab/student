<?php
include_once "../conn_doc/conn.php";
if(ISSET($_POST['save'])){
    $num_emp = $_POST['num_emp'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $gender = $_POST['gender'];
    $part = $_POST['part_doc'];
    $password = md5($_POST['password']);
    mysqli_query($conn, "INSERT INTO emp
    VALUES ('','$num_emp','$firstname','$lastname','$gender','$part','$password')");

     echo "<script>alert(' تمت الاضافة')
        location.href='add_emp.php';</script>";
}
        