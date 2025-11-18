<?php
@session_start();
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
		<div class="title">Registration</div>
		<div class="pilihan">
			<form action="" method="post">
				<div>
					<center><input type="text" name="name" placeholder="Full Name" title="Enter your name" class="lg"></center>
				</div>
				<div class="jarak">
					<center><input type="text" name="ic_no" placeholder="IC. No" title="Enter your ic number" class="lg"></center>
				</div> 
				<div class="jarak">
					<center><input type="text" name="phone_num" placeholder="Phone Number" title="Enter your phone number" class="lg"></center>
				</div>
				<div class="jarak">
					<center>
						<td><select name="gender" style="width:215px;padding:10px">
						<option value="" disabled selected hidden>Gender</option>
						<option value="MALE">MALE</option>
						<option value="FEMALE">FEMALE</option>
						</select></td>
					</center>
				</div>
				<div class="jarak">
				<center><input type="text" name="staff_student_id" placeholder="Staff ID / Student ID" title="Fill your staff or student id" class="lg"></center>
				</div>
				<div class="jarak">
					<center>
						<td><select name="category" style="width:215px;padding:10px">
						<option value="" disabled selected hidden>Category</option>
						<option value="PKS STAFF">PKS STAFF</option>
						<option value="STUDENT">STUDENT</option>
						</select></td>
					<center>
				</div>
				<div class="jarak">
					<center>
						<td><select name="state" style="width:215px;padding:10px">
						<option value="" disabled selected hidden>Origin State</option>
						<option value="JOHOR">JOHOR</option>
						<option value="KEDAH">KEDAH</option>
						<option value="KELANTAN">KELANTAN</option>
						<option value="MALACCA">MALACCA</option>
						<option value="NEGERI SEMBILAN">NEGERI SEMBILAN</option>
						<option value="PAHANG">PAHANG</option>
						<option value="PERAK">PERAK</option>
						<option value="PERLIS">PERLIS</option>
						<option value="PULAU PINANG">PULAU PINANG</option>
						<option value="SABAH">SABAH</option>
						<option value="SARAWAK">SARAWAK</option>
						<option value="SELANGOR">SELANGOR</option>
						<option value="TERENGGANU">TERENGGANU</option>
						<option value="KUALA LUMPUR">KUALA LUMPUR</option>
						<option value="LABUAN">LABUAN</option>
						<option value="PUTRAJAYA">PUTRAJAYA</option>
						</select></td>
					</center>
				</div>
				<div class="jarak">
					<center><input type="email" name="email" placeholder="E-mail" title="Enter your email here" class="lg"></center> 
				</div>
				<div class="jarak">
					<center><input type="password" name="password" placeholder="Password" title="Create your own password" class="lg"></center>
				</div>
				<div class="jarak">
					<center><input type="password" name="confirm_password" placeholder="Confirm Password" title="Please confirm your password" class="lg"></center>
				</div>
				<div class="jarak">
					<center><input type="submit" name="register" value="REGISTER" class="button"></center>
				</div>
			</form>
		</div>
	</div>
	
	<?php
	$name = @$_POST['name'];
	$ic_no = @$_POST['ic_no'];
	$phone_num = @$_POST['phone_num'];
	$gender = @$_POST['gender'];
	$staff_student_id = @$_POST['staff_student_id'];
	$category = @$_POST['category'];
	$state = @$_POST['state'];	
	$email = @$_POST['email'];
	$password = @$_POST['password'];
	$confirm_password = @$_POST['confirm_password'];
	$register = @$_POST['register'];
	
	$password = mysqli_real_escape_string($conn,sha1($password));
	$confirm_password = mysqli_real_escape_string($conn,sha1($confirm_password));
	
	if($register){
		if($name == "" || $ic_no == "" || $phone_num == "" || $gender == "" || $staff_student_id == "" || $category == "" || $state == "" || $email == "" || $confirm_password == "" || $password == ""){
			?><script type="text/javascript">alert("Please fill in all the information");</script><?php
		}else if($password != $confirm_password){
			?><script type="text/javascript">alert("Password didn't match, please try again");</script><?php
		}
			if(!preg_match('/^[0-9]*$/', $ic_no)){
				?> <script type="text/javascript"> alert("IC Number only can be filled with a number");
				window.location.href = "registration.php";
				</script>
			<?php }
			else if(strlen ($ic_no) != 12){
				?> <script type="text/javascript"> alert("IC Number must contain 12 digits");
				window.location.href = "registration.php";
				</script>
			<?php }
		else{
			include "key.php";
			$randomString = generateRandomString();
			$sql = mysqli_query($conn, "insert into residents_details (name, ic_no, phone_num, gender, staff_student_id, category, state, email,password, random_string) 
			values ('$name', '$ic_no', '$phone_num' , '$gender', '$staff_student_id', '$category', '$state', '$email', '$password', '$randomString') ") or die (mysqli_error($conn));
			?><script type="text/javascript">alert("You are successfully register, please verify your email first");
			window.location.href="residentLogin.php";
			</script>
		<?php }
		include "testEmail.php";
		$subject = "Registration Validation";
		$body = "Thanks for verifying your account!<br><br><a href = 'https://ers.jtmk.org/validate.php?randomString=$randomString'>Click Here To Verify</a><br><br>Sincerely,<br>ERS POLIKU";
		ersEmail($email, $subject, $body);
	} ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>