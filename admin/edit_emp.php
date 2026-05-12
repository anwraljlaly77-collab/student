<?php
include_once "start_seisson.php";
include_once "../conn_doc/conn.php";
include_once "nav.php";
$emp_id=$_GET['id'];
$sql = mysqli_query($conn,"SELECT * FROM emp WHERE emp_id='$emp_id'");
while ($row = mysqli_fetch_array($sql)){
  $query2 = "select * from  emp order by num_emp desc limit 1";
         $result2 = mysqli_query($conn,$query2);
         $row = mysqli_fetch_array($result2);
         error_reporting(0);
    $last_id = $row['num_emp'];
       if($last_id == "")
       {
          $id_emp = "EMP1";
       }
       else
       {
             $id_emp = substr($last_id, 3);
             $id_emp = intval($id_emp);
             $id_emp = "EMP". ($id_emp + 1);
       }
?>
<br> <br>
<center>
    <div class="container-sm" dir="rtl">

    <div class="form-row">
        <div class="col">
            <form method="POST" action="">
               <br>
            <h4> تعديل موظف</h4>
            <div class="col-md-6">
            <pr />
            <div class="form-group">
            <lable> رقم الموظف</lable>

            <input type="hidden" name="emp_id"  class="form-control"
             style="color: blue" readonly value="<?php  echo $row ['emp_id'] ?>"/>


            <input type="text" name="num_emp"  class="form-control"
             style="color: blue" readonly value="<?php  echo $row ['num_emp'] ?>"/>

            </div>
            <br />

        <div class="form-group">
            <lable>الاسم الاول</lable>
            </div>
            <input type="text" name="firstname"  class="form-control"
            required="required" value="<?php  echo $row ['firstname'] ?>" /> 
            </div>


        
            <div class="form-group">
                <lable>الاسم الاخير</lable>

            <input type="text" name="lastname"  class="form-control"
                      required="required" value="<?php  echo $row ['lastname'] ?>"/> 
            </div>
            <div class="form-group">
                <lable> الجنس</lable>
                <select name="gender" class="form-control" required="required"  value="<?php  echo $row ['gender'] ?>">
                    <option value="" selected disabled>اختار الجنس</option>
                    <option value="ذكر"> ذكر</option>
                    <option value="انثى"> انثى</option>
                    </select>
             </div>

             <div class="form-inline">

                <lable> الاقسام</lable>
                <select name="part_doc" class="form-control" required="required" value="<?php  echo $row ['part_doc'] ?>">

                    <option value="" selected disabled>اختار قسم</option>
                    <?php
            $sql = "SELECT * FROM info_part";
            $result = mysqli_query($conn, $sql );
            while ($row=mysqli_fetch_array($result)){
                ?>
                                 <option value=" <?php echo $row ['part_name'] ?>"> 
                                    <?php echo $row ['part_name'] ?>

                                 </option>
                                 <?php
            }
                ?>
                    </select>
             </div>
             <br />
             <div class="form-group">
                <lable>كلمة المرور</lable>
                <input type="password" name="password" 
                class="form-control" required="required" value="<?php  echo $row ['password'] ?>"/>
            </div>
        </div>
    </div>
         <br />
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
           $emp_id = $_POST['emp_id'];
            $num_emp = $_POST['num_emp'];
            $firstname = $_POST['firstname'];
            $lastname = $_POST['lastname'];
            $gender = $_POST['gender'];
            $part = $_POST['part_doc'];
            $password = md5($_POST['password']);
         mysqli_query($conn, "UPDATE emp SET num_emp='$num_emp',
        firstname='$firstname',lastname='$lastname',gender='$gender',
         part_doc='$part',password='$password' WHERE emp_id='$emp_id'");
        
           echo "<script>alert(' تمت تعديل البياتان بنجاح')
           location.href='show_emp.php';</script>";
        }


