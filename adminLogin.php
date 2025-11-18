<?php
@session_start();
if(isset($_SESSION['admin_login']) && $_SESSION['admin_login']==true && $_SESSION['role'] == 'ERTPKS'){
	header("location:dashboard.php");
}
else if (isset($_SESSION['admin_login']) && $_SESSION['admin_login']==true && $_SESSION['role'] == 'PENGARAH'){
	header("location:pengarah.php");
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
	<title>ADMIN LOGIN</title>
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
					<center><input type="text" name="username" placeholder="Username" class="lg"></center>
				</div>
				<div class="jarak">
					<center><input type="password" name="password" placeholder="Password" class="lg"></center>
				</div>
				<div class="jarak">
					<center><input type="submit" name="login" value="LOGIN" class="button"></center>
				</div>
			</form>
			</div>
	</div>
			<?php
			$username = @$_POST['username'];
			$password = @$_POST['password'];
			$login = @$_POST['login'];
			
			$username = mysqli_real_escape_string($conn,$username);
			$password = mysqli_real_escape_string($conn,sha1($password));
			
			$_SESSION['username']=$username;

			if($login){
				if($username == "" || $password == ""){
					?><script type="text/javascript">alert("Please enter your username or password");</script><?php
				}else{
					$sql = mysqli_query($conn, "select username, password, role from admin where username = '$username' and password = '$password' ") or die (mysqli_error($conn));
					$check = mysqli_num_rows($sql);
					$data = mysqli_fetch_array($sql);
				
				
					if($check > 0){
						
						$_SESSION['admin_login']=true;
						
						if($data ['role']=="ERTPKS"){
		                $_SESSION['username'] = $username;
		                $_SESSION['role'] = "ERTPKS";
		
		                 header("location:dashboard.php");
						 
				        }
					
						else if($data ['role']=="PENGARAH"){
						$_SESSION['username'] = $username;
		                $_SESSION['role'] = "PENGARAH";
						
						header("location:pengarah.php");
					    }
						
					}
					else{
						?><script type="text/javascript"> alert("Please check your username or password");</script>
						<?php
					}
				}
			}?>
			
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>