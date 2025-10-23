<?php session_start();
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid']==0)) {
  header('location:logout.php');
  } else{

if(isset($_POST['submit']))
{
$adminid=$_SESSION['aid'];
$cpassword=$_POST['currentpassword'];
$newpassword=$_POST['newpassword'];
$query=mysqli_query($con,"select id from tbl_login where id='$adminid' and   password='$cpassword'");
$row=mysqli_fetch_array($query);
if($row>0){
$ret=mysqli_query($con,"update tbl_login set password='$newpassword' where id='$adminid'");
echo '<script>alert("Your password successully changed.")</script>';
} else {

echo '<script>alert("Your current password is wrong.")</script>';
}

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>add course</title>
<!-- Bootstrap Core CSS -->
<link href="bower_components/bootstrap/dist/css/bootstrap.min.css"
	rel="stylesheet">
<!-- MetisMenu CSS -->
<link href="bower_components/metisMenu/dist/metisMenu.min.css"
	rel="stylesheet">
<!-- Custom CSS -->
<link href="dist/css/sb-admin-2.css" rel="stylesheet">
<!-- Custom Fonts -->
<link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

<style>
body {
  background-color: #f7f9fc;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.page-header {
  font-weight: bold;
  color: #2c3e50;
  margin-top: 20px;
  text-transform: uppercase;
}

.panel {
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  border: none;
}

.panel-heading {
  background-color: #007bff !important;
  color: #fff !important;
  font-weight: 600;
  font-size: 18px;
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
  transition: 0.3s;
  border: 1px solid #ccc;
}

.form-control:focus {
  border-color: #007bff;
  box-shadow: 0 0 6px rgba(0,123,255,0.4);
}

.btn-primary {
  background-color: #007bff;
  border: none;
  border-radius: 6px;
  padding: 10px 25px;
  transition: 0.3s;
}

.btn-primary:hover {
  background-color: #0056b3;
}

.card-container {
  background-color: #fff;
  border-radius: 12px;
  padding: 30px;
  margin: 40px auto;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.text-danger {
  color: #e74c3c;
}

@media (max-width: 768px) {
  .col-lg-4, .col-lg-6 {
    width: 100%;
  }
}
</style>

</head>
<script type="text/javascript">
function checkpass()
{
if(document.changepassword.newpassword.value!=document.changepassword.confirmpassword.value)
{
alert('New Password and Confirm Password field does not match');
document.changepassword.confirmpassword.focus();
return false;
}
return true;
} 

</script>
<body>
<form method="post" >
	<div id="wrapper">

		<!-- Navigation -->
		<?php include('leftbar.php')?>;

<!--nav-->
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
						<div class="panel-heading">Admin Change Password</div>
						<div class="panel-body">
							<div class="row">
						 	<div class="col-lg-10">
									     <form class="form-validate form-horizontal" method="post" action="" name="changepassword" onsubmit="return checkpass();">
										<div class="form-group">
											<div class="col-lg-4">
					 <label>Current Password<span id="" style="font-size:11px;color:red">*</span>	</label>
											</div>
											<div class="col-lg-6">
			
  <input type="password" name="currentpassword" class=" form-control" required= "true" value="">   
								</div>
											
										</div>	
										
								<br><br>
								
		<div class="form-group">
		<div class="col-lg-4">
		<label>New Password<span id="" style="font-size:11px;color:red">*</span></label>
		</div>
		<div class="col-lg-6">
   <input type="password" name="newpassword" id="newpassword" class="form-control" value="" required>      
		</div>
	 </div>	
										
	 <br><br>								
										
	<div class="form-group">
	<div class="col-lg-4">
	 <label>Confirm Password</label>
	</div>
	<div class="col-lg-6">
    <input type="password" name="confirmpassword" id="confirmpassword" class="form-control" value="" required>
	
	</div>
	</div>
	</div>	
										
		<br><br>		
		
							<div class="form-group">
											<div class="col-lg-4">
												
											</div>
											<div class="col-lg-6"><br><br>
							<input type="submit" class="btn btn-primary" name="submit" value="Change"></button>
											</div>
											
										</div>		
													
				</div>
</form>
					</div>
								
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
