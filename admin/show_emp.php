<?php
include_once "start_seisson.php";
include_once "../conn_doc/conn.php";
include_once "nav.php";
?>

<div class="container-sm">
    <div class="alert alert-info">
        <h3>عرض الموظفين</h3>
    </div>

    <a href="add_emp.php" class="btn btn-info"
    style="font-weight: 600;">اضفة موضف</a>

    <br /><br />
    <table class="table table-striped">
        <thead>
            <tr>
                 <th>رقم الموظف</th>
                <th>الاسم الاول</th>
                <th>الاسم الاخير</th>
                <th> الجنس</th>
                <th> القسم</th>
                <th> كلمة المرور</th>
                <th> الخيارات</th>
            </tr>
        </thead>
        <tbody>

              <?php
               $sql = mysqli_query($conn, "SELECT * FROM emp");
              while($row =mysqli_fetch_array($sql)){
                ?>
                <tr>
                <td><?php echo $row ['num_emp'] ?></td>
                <td><?php echo $row ['firstname'] ?></td>
                <td><?php echo $row ['lastname'] ?></td>
                <td><?php echo $row ['gender'] ?></td>
                <td><?php echo $row ['part_doc'] ?></td>
                <td>*****</td>


                <td>

                <a href="edit_emp.php?id=<?php  echo  $row ['emp_id']?>" class="btn btn-warning"
                style="font-weight: 600;">تعديل</a>

                <a href="del_emp.php?id=<?php  echo  $row ['emp_id']?>" class="btn btn-danger"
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