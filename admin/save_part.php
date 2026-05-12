<?php
include_once "../conn_doc/conn.php";

$part_name=$_POST['name_part'];


$sql="INSERT INTO info_part(part_name) VALUES ('$part_name')";

$result=mysqli_query($conn,$sql);

echo "<script>alert(' تمت الاظافة')
        location.href='part_in.php'; </script>";
