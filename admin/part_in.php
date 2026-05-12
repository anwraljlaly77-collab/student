<?php
include_once "start_seisson.php";
include_once "../conn_doc/conn.php";
include_once "nav.php";

?>

<center>
    <div class="container-sm" dir="rtl">

    <div class="form-row">
        <div class="col">
            <form method="POST" action="save_part.php">
               <br>
            <h4> إضفة قسم</h4>


        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div class="form-group">

            <input type="text" name="name_part"  class="form-control"
                      required="required" > 
            </div>

            <br />
            
            </div>
        </div>

        <button  name="save" class="btn btn-success"></span> حفظ</button>
</div>
</form>
</div>


    <?php
include_once "js.php";
?>
