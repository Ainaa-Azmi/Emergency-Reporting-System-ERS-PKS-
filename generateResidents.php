<?php
@session_start();
if(isset($_SESSION['admin_login']) && $_SESSION['admin_login']==true){
include "inc/connection.php";
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script type="text/javascript" src="appSub.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<title>GENERATE REPORT</title>
	<style>
	@media print {
		.noprint {
			visibility: hidden;
		}
	}
	</style>
</head>
<body>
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
				<ul class="navbar-nav ms-auto mb-2 mb-lg-0">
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
				</ul>
		</div>
	</div>
</nav>

<br>

<div class="container">
	<div><h2 align="center">GENERATE RESIDENTS REPORT</h2></div>
		<div class="info noprint">
			<form action="" method="POST" align="center">
			<input type="text" name="cari" placeholder="JKKP6 or JKKP7">
			<input type="submit" name="search" value="SEARCH" style="background: #34495E; color: white;">
			</form>
		</div><br>
	<table class="table table-striped">
	  <thead>
		<tr>
		<th scope="col">NO.</th>
		  <th scope="col">NAME</th>
		  <th scope="col">IC NO</th>
		  <th scope="col">PHONE NO</th>
		  <th scope="col">INCIDENT LOCATION</th>
		  <th scope="col">INCIDENT DATE</th>
		  <th scope="col">REPORT</th>
		  <th scope="col">TYPE OF REPORT</th>
		  <th scope="col" class="noprint">ACTION</th>
	  </thead>
	  <tbody>
		<?php
			$cari = @$_POST['cari'];
			$search = @$_POST['search'];
			
			if($search){
				if($cari != ""){
					$sql = mysqli_query($conn, "select * from report where types_of_report like '%$cari%'") or die (mysqli_error($conn));
				} else{
					$sql = mysqli_query($conn, "select * from report") or die (mysqli_error($conn));
				}
			} else{
				$sql = mysqli_query($conn, "select * from report where staff_student_id != '' ") or die (mysqli_error($conn));
			}
			
			$check = mysqli_num_rows($sql);
				if($check < 1){
					?>
					<tr>
						<th colspan="9">Not Found</th>
					</tr>
					<?php
				} else{
					$no = 0;
					while($data = mysqli_fetch_array($sql)){
						$no++;
					?>
					<tr>
					    <td><?php echo $no; ?></td>
						<td scope="row"><?php echo $data['name']; ?></td>
						<td scope="row"><?php echo $data['ic_no']; ?></td>
						<td scope="row"><?php echo $data['phone_num']; ?></td>
						<td scope="row"><?php echo $data['incident_location']; ?></td>
						<td scope="row"><?php echo $data['incident_date']; ?></td>
						<td scope="row"><?php echo $data['report']; ?></td>
						<td scope="row" type="hidden"><?php echo $data['types_of_report'];?></td>
						<td class="noprint">
							<form id="myform<?php echo $no;?>" action="print.php" method="POST" target="_blank">
								<input type="hidden" value="<?php echo $data['id_report']; ?>" name="id_report">
								<img onclick="$('#myform<?php echo $no;?>').submit();" src="https://img.icons8.com/ios-glyphs/24/000000/print.png"/>
							</form>
						</td>
					</tr>
					<?php
					}
				}
			?>
	  </tbody>
	</table>
	<button type="button" class="btn btn-primary noprint" onClick="window.print()">PRINT</button>
</div>
</body>
</html>
<?php } else{
	?> Go to <a href="index.php">Main Page</a><?php
}?>