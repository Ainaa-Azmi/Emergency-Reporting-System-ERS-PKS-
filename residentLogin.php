<?php
@session_start();
if(isset($_SESSION['Residents_Login']) && $_SESSION['Residents_Login']==true){
	header("location:formResidents.php");
}
include "inc/connection.php";
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="style.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<title>RESIDENT LOGIN</title>
</head>
<style>
body{
	width: auto;
	height: 100%;
	background-image:linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)), url(poli.jpeg);
	background-size:cover;
  	background-position:center center;
  	background-attachment: fixed;
}
</style>
<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
		<div class="container-fluid">
			<a href="index.php" class="navbar-brand"><img src="logo.jpeg" width="130px"></a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav">
					<li class="nav-item">
						<a class="nav-link" href="index.php">HOME</a>
					</li>
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">CONTACT</a>
						<ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
							<li><a class="dropdown-item" href="contactPublic.php">PUBLIC EMERGENCY LINE</a></li>
							<li><a class="dropdown-item" href="contactPKS.php">PKS EMERGENCY LINE</a></li>
						</ul>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="about.php">ABOUT US</a>
					</li>
			</div>
		</div>
	</nav>
	
	<div class="container1">
		<div class="title">LOGIN</div>
		<div class="pilihan">
			<form action="" method="post">
				<div>
					<center><input type="text" name="no" placeholder="Staff ID / Student ID" class="lg"></center>
				</div>
				<div class="jarak">
					<center><input type="password" name="password" placeholder="Password" class="lg"></center>
				</div>
				<div class="jarak">
					<center>Don't have an account?<p><a href="registration.php">REGISTER HERE</a></p>
					</center>
				</div>
				<div class="jarak">
					<center><input type="submit" name="login" value="LOGIN" class="button"></center>
				</div>
			</form>
		</div>
	</div>
	
	<?php
	$no = @$_POST['no'];
	$password = @$_POST['password'];
	$login = @$_POST['login'];
	
	$no = mysqli_real_escape_string($conn,$no);
	$password = mysqli_real_escape_string($conn,sha1($password));
	
	
	if($login){
		if($no == "" || $password == ""){
			?><script type="text/javascript">alert("Enter your Staff ID / Student ID and Password");</script><?php
		}
		else{
			$sql = mysqli_query($conn, "select staff_student_id, password, name, ic_no, phone_num, email, gender, state ,category from residents_details where staff_student_id = '$no' and password = '$password' and validation_status = '1' ") or die (mysqli_error($conn));
			$result = mysqli_fetch_array($sql);
			$check = mysqli_num_rows($sql);
			if($check >=1){
				$_SESSION['Residents_Login'] = true;
				$_SESSION['staff_student_id']= $no;
				$_SESSION['name']= $result['name'];
				$_SESSION['ic_no']= $result['ic_no'];
				$_SESSION['phone_num']= $result['phone_num'];
				$_SESSION['email']= $result['email'];
				$_SESSION['gender']= $result['gender'];
				$_SESSION['category']= $result['category'];
				$_SESSION['state']= $result['state'];
				header ("Location:formResidents.php");
				exit();
			}
			else{
				?> <script type="text/javascript"> alert("Please check your Staff ID / Student ID, Password and make sure your email already verify");
				window.location.href="residentLogin.php"; </script>
				<?php
			}
		}
	}
	?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>