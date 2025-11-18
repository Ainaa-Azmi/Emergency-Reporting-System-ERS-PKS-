<?php
require __DIR__ . '/vendor/autoload.php';
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

@session_start();
if(isset($_SESSION['Residents_Login']) && $_SESSION['Residents_Login']==true){
include "inc/connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<title>ERT PKS</title>
</head>

<body style = "background:#C15F47;">
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
		<div class="container-fluid">
			<a href = "index.php"class="navbar-brand" href="#"><img src="logo.jpeg" width="130px"></a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" href="index.php">HOME</a>
				</li>
				<li class="nav-item">
				<a class="nav-link" href="history.php">HISTORY</a>
				</li>
				<li class="nav-item">
				<a class="nav-link" href="logout.php">LOGOUT</a>
				</li>
			</div>
		</div>
	</nav>
	
	<br>
	
	<div class="container">
        <div><h2 align="center">EMERGENCY REPORT</h2></div>
		<form class="row g-3" action="" method="POST" enctype="multipart/form-data">
			<table border="1" align="center" width="65%" height="40%">
			
				<div class="col-md">
					<div class="form-floating">
						<select class="form-select" name="types_of_report" aria-label="Floating label select example">
							<option hidden selected></option>
							<option value="JKKP6">JKKP6 - ACCIDENT</option>
							<option value="JKKP7">JKKP7 - POISONING</option>
						</select>
						<label for="floatingSelectGrid">TYPES OF REPORT</label>
					</div>
				</div>
				<div class="row g-2">
					<div class="col-md">
						<div class="form-floating mb-3">
							<input type="text" class="form-control" name="staff_student_id" readonly value="<?php echo $_SESSION['staff_student_id'];?>"/>
					        <label for="floatingPassword">STAFF ID / STUDENT ID</label>
						</div>
					</div>
					<div class="col-md">
						<div class="form-floating">
							<input type="text" class="form-control" name="phone_num" readonly value="<?php echo $_SESSION['phone_num'];?>"/>
					        <label for="floatingPassword">PHONE NUMBER</label>
						</div>
					</div>
				</div>
				<div class="row g-2">
					<div class="col-md">
						<div class="form-floating mb-3">
							<input type="text" class="form-control" name="nama" readonly value="<?php echo $_SESSION['name'];?>"/>
							<label for="floatingInput">FULL NAME</label>
						</div>
					</div>
					<div class="col-md">
						<div class="form-floating">
							<input type="text" class="form-control" name="gender" readonly value="<?php echo $_SESSION['gender'];?>"/>
							<label for="floatingInput">GENDER</label>
						</div>
					</div>
				</div>
				<div class="row g-2">
					<div class="col-md">
						<div class="form-floating mb-3">
							<input type="text" class="form-control" name="ic_no" readonly value="<?php echo $_SESSION['ic_no'];?>"/>
							<label for="floatingInput">IC NUMBER</label>
						</div>
					</div>
					<div class="col-md">
						<div class="form-floating">
							<input type="text" class="form-control" name="category" readonly value="<?php echo $_SESSION['category'];?>"/>
							<label for="floatingSelectGrid">CATEGORY</label>
						</div>
					</div>
				</div>
  
				<div class="row g-2">
					<div class="col-md">
						<div class="form-floating mb-3">
							<input type="email" class="form-control" name="email" readonly value="<?php echo $_SESSION['email'];?>"/>
							<label for="floatingInput">E-MAIL</label>
						</div>
					</div>
					<div class="col-md">
						<div class="form-floating">
							<input type="text" class="form-control" name="state" readonly value="<?php echo $_SESSION['state'];?>"/>
							<label for="floatingInput">STATE</label>
						</div>
					</div>
				</div>

				<div class="form-floating mb-3">
					<input type="text" class="form-control" name="incident_location" title="Enter your incident location"/>
					<label for="floatingPassword">INCIDENT LOCATION</label>
				</div>
  
				<div class="row g-2">
					<div class="col-md">
						<div class="form-floating mb-3">
							<input type="date" class="form-control" name="incident_date" title="Select your incident date"/>
							<label for="floatingInput">INCIDENT DATE</label>
						</div>
					</div>
					<div class="col-md">
						<div class="form-floating">
							<input type="time" class="form-control" name="incident_time" title="Select your incident time"/>
							<label for="floatingInputGrid">INCIDENT TIME</label>
						</div>
					</div>
				</div>
				<div class="form-floating mb-3">
					<textarea class="form-control" name="report" title="Do your report here"></textarea>
					<label for="floatingPassword">REPORT</label>
				</div>
				<div class="mb-3">
					<label for="formFileLg" class="form-label"><b>UPLOAD IMAGE</b></label>
					<input class="form-control form-control-lg" type="file" name="file" id="img" accept="image/*">
				</div>
				<div class="mb-3">
					<div class="col-auto">
						<input type="submit" id="send-push-button" name="submit" class="btn btn-dark mb-3" value="SUBMIT"/>
					</div>
				</div>
			</table>
		</form>
		
		<?php
		$allowed_image_extension = array(
        "png",
        "jpg",
        "jpeg",
		"jfif"
		);
	
		$types_of_report = @$_POST['types_of_report'];
		$name = @$_POST['nama'];
		$staff_student_id = @$_POST['staff_student_id'];
		$ic_no = @$_POST['ic_no'];
		$phone_num = @$_POST['phone_num'];
		$gender = @$_POST['gender'];
		$category = @$_POST['category'];
		$state = @$_POST['state'];
		$email = @$_POST['email'];
		$incident_location = @$_POST['incident_location'];
		$incident_date = @$_POST['incident_date'];
		$incident_time = @$_POST['incident_time'];
		$report = @$_POST['report'];
		
		$sumber = @$_FILES['file']['tmp_name'];
		$target = 'img/';
		$file = @$_FILES['file']['name'];
		$file_extension = pathinfo($file, PATHINFO_EXTENSION);
		
		$submit = @$_POST['submit'];
		
		function reportWithImages ($conn, $types_of_report, $name, $ic_no, $phone_num, $staff_student_id, $gender, $category, $state, $email, $incident_location, $incident_date, $incident_time, $report, $file, $sumber, $target, $file_extension, $submit, $allowed_image_extension){
			if($submit){
				if($staff_student_id ==  "" || $types_of_report == "" || $name == "" || $gender == "" || $ic_no == "" || $phone_num == "" || $category == "" ||$state == "" || $email == "" || $incident_location == "" || $incident_date == "" || $incident_time == "" ||  $report == "" ||$file == "") {
					?> <script type="text/javascript"> alert("Please fill in all the information");</script> <?php
				}
				else if(! in_array($file_extension, $allowed_image_extension)){
					?><script type="text/javascript"> alert("This file is not allowed to uploaded");</script><?php
				} 
				else{
					$move = move_uploaded_file($sumber, $target.$file);
					if($move){
						mysqli_query($conn, "insert into report (types_of_report, name, ic_no, phone_num, staff_student_id, gender, category, state, email, incident_location, incident_date, incident_time, report, file) 
						values ('$types_of_report', '$name', '$ic_no', '$phone_num', '$staff_student_id','$gender','$category','$state', '$email', '$incident_location', '$incident_date', '$incident_time', '$report', '$file')") or die (mysqli_error($conn));
						?><script type="text/javascript" >alert("Report submitted");</script><?php
						$sql = mysqli_query($conn, "select * from subscribe_noti") or die (mysqli_error($conn));
						$check = mysqli_num_rows($sql);
						if($check > 0){
							while($data = mysqli_fetch_array($sql)){
								$subvalue = unserialize($data['subvalue']);
								$subscription = Subscription::create($subvalue);

								$auth = array(
									'VAPID' => array(
										'subject' => 'https://github.com/Minishlink/web-push-php-example/',
										'publicKey' => file_get_contents(__DIR__ . '/keys/public_key.txt'),
										'privateKey' => file_get_contents(__DIR__ . '/keys/private_key.txt'),
									),
								);

								$webPush = new WebPush($auth);

								$report = $webPush->sendOneNotification(
									$subscription,
									"Hello! 👋 You Have New Report"
								);

								$endpoint = $report->getRequest()->getUri()->__toString();

								if ($report->isSuccess()) {
									"[v] Message sent successfully for subscription {$endpoint}.";
								}
								else {
									"[x] Message failed to sent for subscription {$endpoint}: {$report->getReason()}";
								}
							}
						}
					} 
				}
			}
		} 
		
		function reportWithoutImages ($conn, $types_of_report, $name, $ic_no, $phone_num, $staff_student_id, $gender, $category, $state, $email, $incident_location, $incident_date, $incident_time, $report, $submit){
			if($submit){
				if($staff_student_id ==  "" || $types_of_report == "" || $name == "" || $gender == "" || $ic_no == "" || $phone_num == "" || $category == "" ||$state == "" || $email == "" || $incident_location == "" || $incident_date == "" || $incident_time == "" ||  $report == "") {
					?> <script type="text/javascript"> alert("Please fill in all the information");</script> <?php
				}
				else{
					mysqli_query($conn, "insert into report (types_of_report, name, ic_no, phone_num, staff_student_id, gender, category, state, email, incident_location, incident_date, incident_time, report, file) 
					values ('$types_of_report', '$name', '$ic_no','$phone_num', '$staff_student_id','$gender','$category','$state', '$email', '$incident_location', '$incident_date', '$incident_time', '$report', '')") or die (mysqli_error($conn));
					?><script type="text/javascript" >alert("Report submitted");</script><?php
					$sql = mysqli_query($conn, "select * from subscribe_noti") or die (mysqli_error($conn));
					$check = mysqli_num_rows($sql);
					if($check > 0){
						while($data = mysqli_fetch_array($sql)){
							$subvalue = unserialize($data['subvalue']);
							$subscription = Subscription::create($subvalue);

							$auth = array(
								'VAPID' => array(
								'subject' => 'https://github.com/Minishlink/web-push-php-example/',
								'publicKey' => file_get_contents(__DIR__ . '/keys/public_key.txt'),
								'privateKey' => file_get_contents(__DIR__ . '/keys/private_key.txt'),
								),
							);

							$webPush = new WebPush($auth);

							$report = $webPush->sendOneNotification(
								$subscription,
								"Hello! 👋 You Have New Report"
							);

							$endpoint = $report->getRequest()->getUri()->__toString();

							if ($report->isSuccess()) {
								"[v] Message sent successfully for subscription {$endpoint}.";
							}
							else {
								"[x] Message failed to sent for subscription {$endpoint}: {$report->getReason()}";
							}
						}
					} 
				}
			}
		}
		
		if($file == ""){
			reportWithoutImages($conn, $types_of_report, $name, $ic_no, $phone_num,$staff_student_id, $gender, $category, $state, $email, $incident_location, $incident_date, $incident_time, $report, $submit);
		}
		else{
			reportWithImages($conn, $types_of_report, $name, $ic_no, $phone_num, $staff_student_id, $gender, $category, $state, $email, $incident_location, $incident_date, $incident_time, $report, $file, $sumber, $target, $file_extension, $submit, $allowed_image_extension);
		} ?>
	</div>
</body>
</html>
<?php }
	else{
		?> Go to <a href="index.php">Main Page</a><?php
	}?>