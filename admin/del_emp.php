<?php
include_once "../conn_doc/conn.php";
$emp_name=$_GET['id'];
$sql=mysqli_query($conn,"DELETE FROM emp WHERE emp_id='$emp_name'");
echo "<script>alert(' تمت حذف البياتان بنجاح')
        location.href='show_emp.php';</script>";
 ?>