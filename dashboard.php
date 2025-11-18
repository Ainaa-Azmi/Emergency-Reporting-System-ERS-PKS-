<?php
@session_start();
if(isset($_SESSION['admin_login']) && $_SESSION['admin_login']==true){
include "inc/connection.php";
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv = "X-UA-Compatible" content = "IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<link rel = "stylesheet" href="css/bootstrap.min.css"/>
	<link rel = "stylesheet" href="css/dataTables.bootstrap5.min.css"/>
	<link rel = "stylesheet" href = "https://cdn.jsdelivr.net/npm/bootstrap-icon@1.4.1/font/bootstrap-icons.css"/>
	<link rel = "stylesheet" href = "css/style.css"/>
	<title>DASHBOARD</title>
</head>
<style>
.glow {
  font-size: 25px;
  color: white;
  background:black;
  text-align: center;
  animation: glow 1s ease-in-out infinite alternate;
}

@-webkit-keyframes glow {
  from {
    text-shadow: 0 0 10px #fff, 0 0 20px #fff, 0 0 30px #e60073, 0 0 40px #e60073, 0 0 50px #e60073, 0 0 60px #e60073, 0 0 70px #e60073;
  }
  
  to {
    text-shadow: 0 0 20px #fff, 0 0 30px #ff4da6, 0 0 40px #ff4da6, 0 0 50px #ff4da6, 0 0 60px #ff4da6, 0 0 70px #ff4da6, 0 0 80px #ff4da6;
  }
}
</style>
<body>
<div><marquee class="glow" direction = "left">WELCOME <?php echo $_SESSION['username'];?> TO EMERGENCY REPORTING SYSTEM</marquee></div>
<?php
$sql_get = mysqli_query($conn, "select * from report where status = 'PENDING'");
$count = mysqli_num_rows($sql_get);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
	<div class="container-fluid">
		<a href="index.php" class="navbar-brand"><img src="logo.jpeg" width="130px"></a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
		  <span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarNav">
			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" href="dashboard.php">DASHBOARD</a>
				</li>
			    <li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
				REPORT LIST
				</a>
				<ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
					<li><a class="dropdown-item" href="residentsReport.php">RESIDENTS</a></li>
					<li><a class="dropdown-item" href="visitorReport.php">VISITORS</a></li>
				</ul>
				</li>
				<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
				GENERATE REPORT
				</a>
				<ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
					<li><a class="dropdown-item" href="generateResidents.php">RESIDENTS</a></li>
					<li><a class="dropdown-item" href="generateVisitor.php">VISITORS</a></li>
				</ul>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="logout.php">LOGOUT</a>
				</li>
			</ul>
			<ul class="navbar-nav ms-auto">
				
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
						<img src="https://img.icons8.com/cotton/25/000000/topic-push-notification.png"/>
						<span class=" top-5 start-5 translate-middle badge rounded-pill bg-danger" id="noti_status"><?php echo "??"; ?></span>
						</img>
					</a>
					<ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink2">
						<li><a class="dropdown-item" id="push-subscription-button">Push notifications !</a></li>
					</ul>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
						<img src="https://img.icons8.com/ultraviolet/25/000000/bell.png"/>
						<span class=" top-5 start-5 translate-middle badge rounded-pill bg-danger"><?php echo $count; ?></span>
						</img>
					</a>
				</li>
			</ul>
		</div>
	</div>
</nav>
<?php
$sql_get = mysqli_query($conn, "select id_report from report");
$report = mysqli_num_rows($sql_get);

$sql_get = mysqli_query($conn, "select staff_student_id from residents_details");
$person = mysqli_num_rows($sql_get);
?>
<main class =  "mt-1 pt-3">
	<div class = "container-fluid">
		<div class = "row">
			<div class = "col-md-12 fw-bold fs-3">DASHBOARD</div>
		</div>
		<div class = "row">
			<div class = "col-md-4">
				<div class = "row">
					<div class = "col-md-6">
						<div class="card text-white bg-success mb-3" style="max-width: 18rem;">
							<div class="card-header">Total Registered </div>
							<div class="card-body">
								<h5 class="card-title"><?php echo $person; ?></h5>
							</div>
						</div>
					</div>
					<div class = "col-md-6">
						<div class="card text-white bg-warning mb-3" style="max-width: 18rem;">
							<div class="card-header">Total report</div>
							<div class="card-body">
								<h5 class="card-title"><?php echo $report; ?></h5>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class = "col-md-4">
				<div class = "card">
					<div class = "card-header">Types of Report</div>
					<div align="center" class = "card-body">
						<div id="piechart" style="width: 350px; height: 200px;"></div>
					</div>
				</div>
			</div>
			<div class = "col-md-4">
				<div class = "card">
					<div class = "card-header">Report Status</div>
					<div align="center" class = "card-body">
						<div id="piechart2" style="width: 350px; height: 200px;"></div>
					</div>
				</div>
			</div>
		</div>
		
		<br>
		
		<div class="container">
			<div><h3 align="center">RESIDENTS PROFILE</h3></div>
				<table class="table table-striped">
				  <thead>
					<tr>
						<th scope="col">NO.</th>
						<th scope="col">NAME</th>
						<th scope="col">IC NUMBER</th>
						<th scope="col">PHONE NUMBER</th>
						<th scope="col">STAFF/STUDENT ID</th>
						<th scope="col">EMAIL</th>
				  </thead>
				  <tbody>
					<?php
						$sql = mysqli_query($conn, "select * from residents_details") or die (mysqli_error($conn));
						$check = mysqli_num_rows($sql);
							if($check < 1){
								?>
								<tr>
									<th colspan="4" align="center" style="padding:10px;">Information Not in The List</th>
								</tr>
								<?php
							} else{
								$no =0;
								while($data = mysqli_fetch_array($sql)){
									$no ++;
									
								?>
								<tr>
								    <td><?php echo $no; ?></td>
									<td><?php echo $data['name']; ?></td>
									<td><?php echo $data['ic_no']; ?></td>
									<td><?php echo $data['phone_num']; ?></td>
									<td><?php echo $data['staff_student_id']; ?></td>
									<td><a href = "mailto: <?php echo $data['email']; ?>"><?php echo $data['email']; ?></a></td>
								</tr>
								<?php
								}
							}
						?>
				  </tbody>
				</table>
		</div>
	</div>
</main>
<script type="text/javascript" src="appSub.js"></script>
<script src = "./js/bootstrap.bundle.min.js"></script>
<script src = "./js/jquery-3.5.1.js"></script>
<script src = "https://cdn.jsdelivr.net/npm/chart.js@3.0.2/dist/chart.min.js"></script>
<script src = "./js/jquery.dataTables.min.js"></script>
<script src = "./js/dataTables.bootstrap5.min.js"></script>
<script src = "./js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
	<script type="text/javascript">
		google.charts.load('current', {'packages':['corechart']});
		google.charts.setOnLoadCallback(drawChart);
		function drawChart(){
			var data = google.visualization.arrayToDataTable([
				['Type Of Report', 'Number'],
				<?php
				$query = "select types_of_report, count(*) as number from report group by types_of_report";
				$result = mysqli_query($conn, $query);
				while($row = mysqli_fetch_array($result)){
					echo "['".$row["types_of_report"]."', ".$row["number"]."],";
				}
				?>
			]);
			var options = { 
			slices: {
				0: { color:'purple'},
				1: {color:'blue' }
			}
			};
			var chart = new google.visualization.PieChart(document.getElementById('piechart'));
			chart.draw(data, options);
		}
	</script>
	<script type="text/javascript">
		google.charts.load('current', {'packages':['corechart']});
		google.charts.setOnLoadCallback(drawChart);
		function drawChart(){
			var data = google.visualization.arrayToDataTable([
				['Report Status', 'Number'],
				<?php
				$query = "select status, count(*) as number from report group by status";
				$result = mysqli_query($conn, $query);
				while($row = mysqli_fetch_array($result)){
					echo "['".$row["status"]."', ".$row["number"]."],";
				}
				?>
			]);
			var options = { 
			slices: {
				0: { color:'orange'},
				1: {color:'red' }
			}
			};
			var chart = new google.visualization.PieChart(document.getElementById('piechart2'));
			chart.draw(data, options);
		}
	</script>
</body>
</html>
<?php } else{
	?> Go to <a href="index.php">Main Page</a><?php
}?>