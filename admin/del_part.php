<?php
include_once "../conn_doc/conn.php";
$part_name=$_GET['id'];
$sql=mysqli_query($conn,"DELETE FROM info_part WHERE part_id='$part_name'");
echo "<script>alert(' تمت حذف البياتان بنجاح')
        location.href='show_part.php';</script>";
 ?>