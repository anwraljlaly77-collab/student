<?php
include_once "../conn_doc/conn.php";


session_start();
?>
<head>
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css" />

    <link rel="stylesheet" type="text/css" href="../css/style.css" />
</head>
<center dir="rtl">
<div class="col-md-4"></div>
<div class="col-md-3">
    <div class="panel panel-info" id="panel-margin">
        <br>
        <div style="background-color:black;"class="panel-heading">
            <h1 style="color:white" class="panel-title" >صفحة دخول </h1>

        </div>
        <div class="panel-body">
             <form  method="POST" action="login.php">
                <div class="form-group">
                    <lable for="username">اسم المستخدم</lable>
                    <input class="form-control" name="username" placeholder="Username"
                     type="text" required="required" >
        </div>


        <div class="form-group">
             <lable for="password">كلمة المرور</lable>
                    <input class="form-control" name="password" placeholder="Password"
                     type="password" required="required" >
        </div>
             <br>
        <div class="form-group">
            <button class="btn btn-blok btn-primary" name="login"> <b> دخول</b>
        </button>
          </div>
        </form>
       </div>
</div>
    </div>
    </center>

    <?php
include_once "js.php";
?>
                    