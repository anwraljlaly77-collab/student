<?php
include_once "../conn_doc/conn.php";
$del_user=$_GET['id'];
$sql=mysqli_query($conn,"DELETE FROM users WHERE user_id='$del_user'");
echo "<script>alert(' تمت حذف البياتان بنجاح')
        location.href='show_users.php';</script>";
 ?>

