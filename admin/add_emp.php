<?php
include_once "start_seisson.php";
include_once "../conn_doc/conn.php";
include_once "nav.php";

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
            <form method="POST" action="save_emp.php">
               <br>
            <h4> إضفة موظف</h4>
            <div class="col-md-6">
            <pr />
            <div class="form-group">
            <lable> رقم الموظف</lable>
            <input type="text" name="num_emp"  class="form-control"
            value="<?php echo $id_emp; ?>" style="color: blue" readonly /> 
            </div>
            <br />

        <div class="form-group">
            <lable>الاسم الاول</lable>
            <input type="text" name="firstname"  class="form-control"
            required="required" /> 
            </div>


        
            <div class="form-group">
                <lable>الاسم الاخير</lable>

            <input type="text" name="lastname"  class="form-control"
                      required="required" /> 
            </div>
            <div class="form-group">
                <lable> الجنس</lable>
                <select name="gender" class="form-control" required="required">
                    <option value="" selected disabled>اختار الجنس</option>
                    <option value="ذكر"> ذكر</option>
                    <option value="انثى"> انثى</option>
                    </select>
             </div>

             <div class="form-inline">

                <lable> الاقسام</lable>
                <select name="part_doc" class="form-control" required="required">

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
                class="form-control" required="required" />
            </div>
        </div>
    </div>
         <br />
        <button  name="save" class="btn btn-success"></span> حفظ</button>
</div>
</form>
</div>
</div>
</div>


    <?php
include_once "js.php";
?>
