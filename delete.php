<?php
@session_start();
if(isset($_SESSION['admin_login']) && $_SESSION['admin_login']==true){
include "inc/connection.php";

	$id_report = @$_POST['id_report'];
	$id_report = mysqli_real_escape_string($conn,$id_report);

	$sql = mysqli_query($conn, "DELETE FROM `report` WHERE id_report= '$id_report'") or die (mysqli_error($conn));
		if (mysqli_affected_rows($conn) > 0) {
			echo "You have successfully delete the data.";
		}
		else {
			echo "You have unsuccessfully delete the data.";
		}

}
	
?>