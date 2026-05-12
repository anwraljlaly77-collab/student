<?php
include_once "start_seisson.php";
include_once "../conn_doc/conn.php";
include_once "nav.php";

?>
   <style>
      .flex-container {
    display: flex;
    flex-wrap:  nowrap;
    padding-left: 100px;
    text-align:center;
    line-height: 50px;
    font-size: 20px;
    width: 10px;
}

   </style>
   
<body>

    <div class="container-fluid">
<?php
       $query=mysqli_query($conn, "SELECT * FROM `users` WHERE `user_id` 
       = '$_SESSION[users]'") ;
       $array = mysqli_fetch_array($query);

       $query = mysqli_query($conn, "SELECT * FROM users");
       $users = mysqli_num_rows($query);

       $query1 = mysqli_query($conn, "SELECT * FROM emp");
       $emp = mysqli_num_rows($query1);
     ?>

             <div class="container-sm">
                <div class="btn-group">
        <div class="dropdown dropstart">
                 <div class="btn-group">
                <button type="button" class="btn btn-primary btn-lg dropdown-toggle"
                data-bs-toggle="dropdown">

                 <?php
                      echo $array['firstname'];
                 ?>


                 </button>
            <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="logout.php">خروج</a></li>
             </ul>

            </div>
        </div>
    </div>

    <div id ="content">
        <br /><br /><br />
        <div class ="alert alert-info"><h3> لوحه التحكم</h3></div>
        <div class ="flex-container" style="width: 50%; Text-align:center;float:left;">
            <div class ="card" style="width: 28rem;">
                 <div class ="card-header">
                    <li class ="list-group-item">المستخدمين</li>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class ="list-group-item"> مجموع المستخدمين:<?php echo $users ?></li>
                        <li class ="list-group-item"><a href="user.php" class ="btn btn-info">
                        إداره المستخدمين</a></li>
                    </ul>
                   </div>
            </div>

            <div class ="flex-container" style="Text-align:center; width: 50%; float:right">
                <div class ="card" style="width: 28rem;">
                     <div class ="card-header">
                         <li class ="list-group-item">المظفين</li>
                    </div>
            </div>
         </div>

        
         </div>
  <?php
include_once "js.php";
?>