<?php
include_once "start_seisson.php";
include_once "../conn_doc/conn.php";
include_once "nav.php";
$part_id=$_GET['id'];
$sql = mysqli_query($conn,"SELECT * FROM info_part WHERE part_id='$part_id'");
while ($row = mysqli_fetch_array($sql)){
?>
<br>
<center>
    <div class="container-sm" dir="rtl">

    <div class="form-row">
        <div class="col">
            <form method="POST" action="">
               <br>
            <h4> تعديل قسم</h4>
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div class="form-group">
                       <input type="hidden" name="part_id"  class="form-control"
                      required="required" value="<?php  echo $row ['part_id']?>">

                      <input type="text" name="part_name"  class="form-control"
                      required="required" value="<?php  echo $row ['part_name']?>">
            </div>

            
            </div>
        </div>

        <button  name="edit" class="btn btn-success"></span> تعديل</button>
</div>
</form>
</div>


    <?php
}
include_once "js.php";
?>

<?php
if(ISSET($_POST['edit'])){
    $part_id=$_POST['part_id'];
    $part_name=$_POST['part_name'];
  mysqli_query($conn, "UPDATE info_part SET 
 part_name='$part_name' WHERE part_id='$part_id'");

  echo "<script>alert(' تمت تعديل البياتان بنجاح')
           location.href='show_part.php';</script>";
}