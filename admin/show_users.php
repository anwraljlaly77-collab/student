<?php
include_once "start_seisson.php";
include_once "../conn_doc/conn.php";
include_once "nav.php";
?>

<div class="container-sm">
    <div class="alert alert-info">
        <h3>عرض المستخدمين</h3>
    </div>

    <a href="user.php" class="btn btn-info"
                style="font-weight: 600;">اضفة مستخدم</a>

    <br /><br />
    <table class="table table-striped">
        <thead>
            <tr>
                 <th>رقم المشرف</th>
                <th>الاسم الاول</th>
                <th>الاسم الاخير</th>
                <th> اسم المستخدم</th>
                <th> النوع</th>
                <th> الخيارات</th>
            </tr>
        </thead>
        <tbody>

              <?php
               $sql = mysqli_query($conn, "SELECT * FROM users");
              while($row =mysqli_fetch_array($sql)){
                ?>
                <tr>
                <td><?php echo $row ['user_id'] ?></td>
                <td><?php echo $row ['firstname'] ?></td>
                <td><?php echo $row ['lastname'] ?></td>
                <td><?php echo $row ['username'] ?></td>
                <td><?php echo $row ['type'] ?></td>
                <td>

                <a href="edit_user.php?id=<?php  echo  $row ['user_id']?>" class="btn btn-warning"
                style="font-weight: 600;">تعديل</a>

                <a href="del_user.php?id=<?php  echo  $row ['user_id']?>" class="btn btn-danger"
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