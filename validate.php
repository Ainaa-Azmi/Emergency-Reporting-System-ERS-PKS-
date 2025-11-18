<?php
@session_start();
include "inc/connection.php";

	$randomString = $_GET['randomString'];
	$randomString = mysqli_real_escape_string($conn,$randomString);
	
	$sql = mysqli_query($conn, "UPDATE `residents_details` SET `validation_status`='1' WHERE random_string= '$randomString'") or die (mysqli_error($conn));
	header ("Location:residentLogin.php");
	
?>