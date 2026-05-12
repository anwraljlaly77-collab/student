<?php
include_once "start_seisson.php";
include_once "../conn_doc/conn.php";
include_once "nav.php";
?>

<div class="container-sm">
    <div class="alert alert-info">
        <h3>عرض الاقسام</h3>
    </div>

    <a href="part_in.php" class="btn btn-info"
        style="font-weight: 600;">اضفة قسم</a>

    <br /><br />
    <table class="table table-striped">
        <thead>
            <tr>
                 <th>رقم القسم</th>
                <th>الاسم القسم</th>
                <th> الخيارات</th>
            </tr>
        </thead>
        <tbody>

              <?php
               $sql = mysqli_query($conn, "SELECT * FROM info_part");
              while($row =mysqli_fetch_array($sql)){
                ?>
                <tr>
                <td><?php echo $row ['part_id'] ?></td>
                <td><?php echo $row ['part_name'] ?></td>
                <td>

                <a href="edit_part.php?id=<?php  echo  $row ['part_id']?>" class="btn btn-warning"
                style="font-weight: 600;">تعديل</a>

                <a href="del_part.php?id=<?php  echo  $row ['part_id']?>" class="btn btn-danger"
                style="font-weight: 600;">حذف</a>
              </td>
              </tr>
                <?php
              }
              ?>
              </tbody>
            </table>
    <?php
include_once "js.php";
?>