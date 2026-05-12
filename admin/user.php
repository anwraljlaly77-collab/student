<?php
include_once "start_seisson.php";
include_once "../conn_doc/conn.php";
include_once "nav.php";
?>
<br>
<center>
    <div class="container-sm" dir="rtl">

    <div class="form-row">
        <div class="col">
            <form method="POST" action="save_user.php">
            <h4> إضفة مشرف</h4>
            <div class="col-md-6">
            <pr />
            <div class="form-group">
            <lable>الاسم الاول</lable>
            <input type="text" name="firstname"  class="form-control"
            required="required" /> 
            </div>

            <div class="form-group">
            <lable>الاسم الثاني</lable>
            <input type="text" name="lastname"  class="form-control"
            required="required" /> 
            </div>

            <div class="form-group">
            <lable>اسم المستخدم</lable>
            <input type="text" name="username"  class="form-control"
            required="required" /> 
            </div>

            <div class="form-group">
            <lable> كلمة المرور</lable>
            <input type="password" name="password"  class="form-control"
            required="required" /> 
            </div>

            <div class="form-group">
            <lable>  الصلاحيات</lable>
            <input type="text" name="type" value="مشرف" 
            class="form-control"readonly="readonly" required="required" /> 
            </div>
        </div>
    </div>
    <br>
        <button  name="save" class="btn btn-success"></span> حفظ</button>
</div>
</form>
</div>
</div>
</div>
</div>


    <?php
include_once "js.php";
?>
