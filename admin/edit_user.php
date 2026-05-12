<?php
include_once "start_seisson.php";
include_once "../conn_doc/conn.php";
include_once "nav.php";
$user_id=$_GET['id'];
$sql=mysqli_query($conn, "SELECT * FROM users WHERE 
user_id='$user_id'");
while ($row = mysqli_fetch_array($sql)){
?>
<br>
<center>
    <div class="container-sm" dir="rtl">

    <div class="form-row">
        <div class="col">
            <form method="POST" action="">
            <h4> تعديل مشرف</h4>
            <div class="col-md-6">
            <pr />
            <div class="form-group">
            <lable>الاسم الاول</lable>

            <input type="hidden" name="user_id"  class="form-control"
            required="required" value="<?php echo $row ['user_id']?>">

            <input type="text" name="firstname"  class="form-control"
            required="required" value="<?php echo $row ['firstname']?>"> 
            </div>

            <div class="form-group">
            <lable>الاسم الثاني</lable>
            <input type="text" name="lastname"  class="form-control"
            required="required" value="<?php echo $row ['lastname']?>"/> 
            </div>

            <div class="form-group">
            <lable>اسم المستخدم</lable>
            <input type="text" name="username"  class="form-control"
            required="required" value="<?php echo $row ['username']?>" /> 
            </div>

            <div class="form-group">
            <lable> كلمة المرور</lable>
            <input type="password" name="password"  class="form-control"
            required="required" value="<?php echo $row ['password']?>"/> 
            </div>

            <div class="form-group">
            <lable>  الصلاحيات</lable>
            <input type="text" name="type" value="مشرف" 
            class="form-control"readonly="readonly" required="required" value="<?php echo $row ['type']?>"/> 
            </div>
        </div>
    </div>
    <br>
        <button  name="edit" class="btn btn-success"></span> تعديل</button>
        
</div>
</form>
</div>
</div>
</div>


    <?php
}
include_once "js.php";
?>
<?php
if(ISSET($_POST['edit'])){
    $user_id = $_POST['user_id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $type = $_POST['type'];

    mysqli_query($conn,"UPDATE `users` SET 
    `firstname`='$firstname',`lastname`='$lastname',
    `username`='$username',`password`='$password',
    `type`='$type' WHERE `user_id`='$user_id'");

    echo "<script>alert(' تمت تعديل البياتان بنجاح')
        location.href='show_users.php';</script>";
}

