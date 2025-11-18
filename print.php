<?php 
@session_start();
include "inc/connection.php";
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<script type="text/javascript">
		window.print();
	</script>
	<title>PRINT REPORT</title>
</head>
<body>

<?php
	$sql = mysqli_query($conn, "select * from report where id_report = '". @$_POST['id_report']."'") or die (mysqli_error($conn));
	while($data = mysqli_fetch_array($sql)){
	?>
	<!DOCTYPE html>
	<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
		<title>PRINT REPORT</title>
		<style>
        @media print {
        .noprint {
        visibility: hidden;
   }
  }
</style>
	</head>
	<body>
	<div class="container">
	<p align="center"><img src="logoP.png" width="200px"/></p>
	<p style="font-family:Arial Black;" align="center";>ACCIDENT/ POISONING REPORT</p>
	<button type="button" class="btn btn-primary noprint" onclick="javascript:window.close()">CLOSE</button><br><br>
	<table class="table table-striped">
	  <thead>
	  <tbody>
		<?php
			$sql = mysqli_query($conn, "select * from report where id_report = '". @$_POST['id_report']."'") or die (mysqli_error($conn));
			while($data = mysqli_fetch_array($sql)){
			?>
					
					<tr>
						<th scope="col">TYPE OF REPORT</th>
						<td><?php echo $data['types_of_report']; ?></td>
					</tr>
					<tr>
						<th scope="col">NAME</th>
						<td><?php echo $data['name']; ?></td>
					</tr>
					<tr>
						<th scope="col">IC NUMBER</th>
						<td><?php echo $data['ic_no']; ?></td>
					</tr>
					<tr>
						<th scope="col">PHONE NUMBER</th>
						<td><?php echo $data['phone_num']; ?></td>
					</tr>
					<tr>
						<th scope="col">STAFF ID/ STUDENT ID</th>
						<td><?php echo $data['staff_student_id']; ?></td>
					</tr>
					<tr>
						<th scope="col">GENDER</th>
						<td><?php echo $data['gender']; ?></td>
					</tr>
					<tr>
						<th scope="col">CATEGORY</th>
						<td><?php echo $data['category']; ?></td>
					</tr>
					<tr>
						<th scope="col">STATE</th>
						<td><?php echo $data['state']; ?></td>
					</tr>
					<tr>
						<th scope="col">E-MAIL</th>
						<td><?php echo $data['email']; ?></th>
					</tr>
					<tr>
						<th scope="col">INCIDENT LOCATION</th>
						<td><?php echo $data['incident_location']; ?></td>
					</tr>
					<tr>
						<th scope="col">INCIDENT DATE</th>
						<td><?php echo $data['incident_date']; ?></td>
					</tr>
					<tr>
						<th scope="col">INCIDENT TIME</th>
						<td><?php echo $data['incident_time']; ?></td>
					</tr>
					<tr>
						<th scope="col">REPORT</th>
						<td><?php echo $data['report']; ?></td>
					</tr>
		
				<?php }
			?>
		</thead>
	  </tbody>
	</table>
	</div>
	</body>
	</html>
	<?php } ?>
</body>
</html>