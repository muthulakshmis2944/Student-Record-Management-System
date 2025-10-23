<?php session_start();
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid']==0)) {
  header('location:logout.php');
  } else{


if(isset($_POST['submit'])){	
$aid=$_SESSION['aid'];
$aname=$_POST['adminname'];
$aemail=$_POST['aemailid'];


$query=mysqli_query($con,"update tbl_login set FullName='$aname',AdminEmail='$aemail' where id='$aid'");
if($query){
echo '<script>alert("Admin Profile updated successfully")</script>';
echo "<script>window.location.href='admin-profile.php'</script>";
}
	
 }

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Edit Profile</title>
<!-- Bootstrap Core CSS -->
<link href="bower_components/bootstrap/dist/css/bootstrap.min.css"
	rel="stylesheet">
<!-- MetisMenu CSS -->
<link href="bower_components/metisMenu/dist/metisMenu.min.css"
	rel="stylesheet">
<!-- Custom CSS -->
<link href="dist/css/sb-admin-2.css" rel="stylesheet">
<!-- Custom Fonts -->
<link href="bower_components/font-awesome/css/font-awesome.min.css"
	rel="stylesheet" type="text/css">

<style>
  body {
    background-color: #f4f7f9;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .page-header {
    font-weight: bold;
    color: #2c3e50;
    text-transform: uppercase;
    margin-top: 20px;
  }

  .panel {
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border: none;
  }

  .panel-heading {
    background-color: #007bff !important;
    color: white !important;
    font-size: 18px;
    font-weight: 600;
    text-align: center;
    border-top-left-radius: 12px !important;
    border-top-right-radius: 12px !important;
    padding: 15px 0;
  }

  label {
    font-weight: 600;
    color: #34495e;
  }

  .form-control {
    border-radius: 6px;
    border: 1px solid #ced4da;
    transition: 0.3s;
  }

  .form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0,123,255,0.3);
  }

  .btn-primary {
    background-color: #007bff;
    border: none;
    border-radius: 8px;
    padding: 10px 25px;
    transition: 0.3s;
  }

  .btn-primary:hover {
    background-color: #0056b3;
  }

  .card-container {
    background-color: white;
    border-radius: 12px;
    padding: 30px;
    margin: 40px auto;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }

  .text-danger {
    font-size: 12px;
  }

  @media (max-width: 768px) {
    .col-lg-4, .col-lg-6 {
      width: 100%;
    }
  }
</style>

</head>
<body>
<form method="post" >
	<div id="wrapper">

		<!-- Navigation -->
		<?php include('leftbar.php')?>;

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
                            <?php 
$adminid=intval($_SESSION['aid']);
$query=mysqli_query($con,"SELECT * FROM tbl_login where id='$adminid'");
$sn=1;
while($res=mysqli_fetch_array($query)){?>	


						<div class="panel-heading"><b>Edit Admin Profile</b></div>
						<div class="panel-body">
							<div class="row">
						 	<div class="col-lg-10">


										<div class="form-group">
											<div class="col-lg-4">
<label>Name</label>
</div>
<div class="col-lg-6">		
<input class="form-control" name="adminname" id="adminname"  value="<?php echo $res['FullName'];?>" required="required">       
</div>
</div>	<br><br>
								
<div class="form-group">
<div class="col-lg-4">
<label>Email id</label>
</div>
<div class="col-lg-6">
<input class="form-control" name="aemailid" id="aemailid" value="<?php echo $res['AdminEmail'];?>" required="required">         
</div>
</div>	
										
<br><br>								
<div class="form-group">
<div class="col-lg-4">
<label>Logind Id/ username</label>
</div>
<div class="col-lg-6">
<input class="form-control" name="loginid" id="loginid" value="<?php echo $res['loginid'];?>" disabled required="required">
<small style="color:red;">Logind Id/ username can't be edit</small></div>
</div> <br><br>	


		
	
<?php }  ?>

<div class="form-group">
<div class="col-lg-4"></div>
<div class="col-lg-6"><br><br><input type="submit" class="btn btn-primary" name="submit" value="Update Profile"></button></div>
</div></div></div>
								
							</div>
							
						</div>
						
					</div>
					
				</div>
				
			</div>
			
		</div>
		

	</div>
	
<script src="bower_components/jquery/dist/jquery.min.js"
		type="text/javascript"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"
		type="text/javascript"></script>
<!-- Metis Menu Plugin JavaScript -->
<script src="bower_components/metisMenu/dist/metisMenu.min.js"
		type="text/javascript"></script>
<!-- Custom Theme JavaScript -->
<script src="dist/js/sb-admin-2.js" type="text/javascript"></script>
</form>
</body>
</html>
<?php } ?>

