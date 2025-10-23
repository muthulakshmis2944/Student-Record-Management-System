<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Management System</title>

<!-- Bootstrap CSS -->
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
/* ===== Navbar Styles ===== */
.navbar {
  background-color: #2c3e50;
  border: none;
  border-radius: 0;
}

.navbar-brand {
  color: #fff !important;
  font-size: 22px;
  font-weight: bold;
  letter-spacing: 1px;
}

.navbar-brand:hover {
  color: #1abc9c !important;
}

/* ===== Sidebar Styles ===== */
.sidebar {
  background-color: #34495e;
  height: 100vh;
  position: fixed;
  width: 220px;
  padding-top: 20px;
}

.sidebar .nav > li > a {

  padding: 12px 20px;
  display: block;
  font-size: 15px;
}

.sidebar .nav > li > a:hover,
.sidebar .nav > li.active > a {
  background-color: #1abc9c;
  color: #fff;
}

.nav-second-level li a {
  background-color: #3b4b5b;
  padding-left: 40px;
}

.nav-second-level li a:hover {
  background-color: #16a085;
}

/* ===== Page Layout Fix ===== */
body {
  margin: 0;
  padding: 0;
  font-family: 'Poppins', sans-serif;
}

#page-wrapper {
  margin-left: 220px;
  padding: 20px;
}

.icon-bar {
  background-color: #fff;
}

/* ===== Responsive Fix ===== */
@media (max-width: 768px) {
  .sidebar {
    position: relative;
    height: auto;
    width: 100%;
  }
  #page-wrapper {
    margin-left: 0;
  }
}
</style>
</head>

<body>

<nav class="navbar navbar-default navbar-static-top" role="navigation"
			style="margin-bottom: 0">

			<div class="navbar-header">
				<button type="button" class="navbar-toggle" data-toggle="collapse"
					data-target=".navbar-collapse">
					<span class="sr-only">Toggle navigation</span> <span
						class="icon-bar"></span> <span class="icon-bar"></span> <span
						class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="index.html">Student Record Management System</a>
			</div>
						 <div class="navbar-default sidebar" role="navigation">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        
                        <li>
                   <a href="dashboard.php"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-file fa-fw"></i> Course<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="add-course.php">Add Course</a>
                                </li>
                                <li>
                                    <a href="manage-courses.php">View</a>
                                </li>
                            </ul>
                            </li>
                
                 <li>
                            <a href="#"><i class="fa fa-files-o fa-fw"></i>Subject<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="add-subject.php">Add Subject</a>
                                </li>
                                <li>
                                    <a href="manage-subjects.php">View</a>
                                </li>
                            </ul>
                           
                        </li>
                        
                   <li>
                            <a href="register.php"><i class="fa fa-user fa-fw"></i>Regsiter</a>
                  </li>     
                                            
                   <li>
                            <a href="manage-students.php"><i class="fa fa-users fa-fw"></i>View Students</a>
                  </li>      
                   <li>
                            <a href="session.php"><i class="fa fa-calendar fa-fw"></i>Session</a>
                  </li>
      
                        <li>
                   <a href="change-password.php"><i class="fa fa-cog fa-fw"></i> Change Password</a>
                        </li>
                 <li>
                   <a href="admin-profile.php"><i class="fa fa-user fa-fw"></i>Admin Profile</a>
                        </li>


                   <li>
                            <a href="logout.php"><i class="fa fa-sign-out fa-fw"></i>Logout</a>
                  </li>
                  </ul>      				  
                </div>
               
            </div>
            
        </nav>

<!-- JS -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

</body>
</html>