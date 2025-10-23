<?php session_start();
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid']==0)) {
  header('location:logout.php');
  } else{ 
    if(isset($_POST['submit'])){    
$status=1;
$session=$_POST['session'];

$sql="update session set status='$status' where session='$session';";
$sql.="update session set status='0' where session!='$session';";
$query = mysqli_multi_query($con, $sql);
if($query){
echo '<script>alert("session updated successfully")</script>';
echo "<script>window.location.href='session.php'</script>";
}
    
 }?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>session</title>
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
    <link href="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css" rel="stylesheet">
    <link href="bower_components/datatables-responsive/css/dataTables.responsive.css" rel="stylesheet">
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
  

<style>
body {
    background-color: #f5f7fa;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

h4.page-header {
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 20px;
}

.panel-default {
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    margin-bottom: 25px;
}

.panel-heading {
    background-color: #3498db !important;
    color: #fff !important;
    font-size: 18px;
    font-weight: bold;
    border-radius: 8px 8px 0 0;
}

label {
    font-weight: 500;
}

.form-control, input[type="radio"] {
    margin-top: 5px;
}

input[type="submit"].btn-primary {
    background-color: #3498db;
    border-color: #3498db;
    font-weight: bold;
    transition: 0.3s;
}

input[type="submit"].btn-primary:hover {
    background-color: #217dbb;
    border-color: #217dbb;
}

.radio-group {
    padding: 10px 0;
}

.current-session {
    font-weight: bold;
    color: #27ae60;
    margin-bottom: 15px;
}

@media (max-width: 768px) {
    .col-lg-2, .col-lg-4, .col-lg-3, .col-lg-9 {
        width: 100%;
        float: none;
        margin-bottom: 15px;
    }
}
</style>


 
</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
      
     <?php include('leftbar.php')?>;

           
         <nav>
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                   <h4 class="page-header"> <?php echo strtoupper("welcome"." ".htmlentities($_SESSION['login']));?></h4>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            View Session
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            
                            <div class="form-group">
		    
			
			 <div class="col-lg-2">
			<label>Session<span id="" style="font-size:11px;color:red">*</span></label>
			
			</div>
                  <div class="col-lg-4">
 <?php $query=mysqli_query($con,"SELECT * FROM `session` where status=1");
            while($res=mysqli_fetch_array($query)){?> 
                <b>Current Session:</b>  <?php echo $res['session']?>
            <?php } ?><br />
<br />
<form method="post">
      <?php $query=mysqli_query($con,"SELECT * FROM `session`");
            while($res=mysqli_fetch_array($query)){?>   
		 <input type="radio" name="session" id="session" value="<?php echo $res['session']?>"  required="required">
		 &nbsp;&nbsp;<?php echo $res['session']?> <br>
		<?php  } ?>
		

			</div>         <br />
            <div class="col-lg-3">&nbsp;</div>
                 <div class="col-lg-9">
<input type="submit" class="btn btn-primary" name="submit" value="Update Session">
				 </div></div>
    
	</form>
                    </div>
                    
	
	
                </div>
                
            </div>
           
           
            
           
        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- jQuery -->
    <script src="bower_components/jquery/dist/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="bower_components/metisMenu/dist/metisMenu.min.js"></script>

    <!-- DataTables JavaScript -->
    <script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
    <script src="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="dist/js/sb-admin-2.js"></script>

    <!-- Page-Level Demo Scripts - Tables - Use for reference -->
    <script>
    $(document).ready(function() {
        $('#dataTables-example').DataTable({
                responsive: true
        });
    });
    </script>
</body>
</html>
<?php } ?>
