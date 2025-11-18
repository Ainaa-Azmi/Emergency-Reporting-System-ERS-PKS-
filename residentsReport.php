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
	<title>RESIDENT REPORT LIST</title>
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
					<a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">REPORT LIST</a>
					<ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
						<li><a class="dropdown-item" href="residentsReport.php">RESIDENTS</a></li>
						<li><a class="dropdown-item" href="visitorReport.php">VISITORS</a></li>
					</ul>
				</li>
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">GENERATE REPORT</a>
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

<br>
<div class="container">
	<div><h2 align="center">RESIDENTS REPORT LIST</h2></div>
		<div class="info">
			<form action="" method="POST" align="center">
				<input type="text" name="cari" placeholder="STATUS or YYYY-MM-DD"/>
				<input type="submit" name="search" value="SEARCH" style="background: #34495E; color: white;"/>
			</form>
		</div><br>
		<table class="table table-striped">
		<thead>
			<tr>
				<th scope="col">NO.</th>
				<th scope="col">STAFF/STUDENT ID</th>
				<th scope="col">CATEGORY</th>
				<th scope="col">DATE</th>
				<th scope="col">STATUS</th>
				<th scope="col" class="text-right">ACTION</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$cari = @$_POST['cari'];
				$search = @$_POST['search'];
				
				if($search){
					if($cari != ""){
						$sql = mysqli_query($conn, "SELECT * FROM report WHERE staff_student_id != '' AND status like '%$cari%' OR incident_date like '%$cari%' ") or die (mysqli_error($conn));
					}
					else{
						$sql = mysqli_query($conn, "SELECT * FROM report where staff_student_id != '' ") or die (mysqli_error($conn));
					}
				}
				else{
					$sql = mysqli_query($conn, "SELECT * FROM report where staff_student_id != '' ") or die (mysqli_error($conn));
				}
				
				$check = mysqli_num_rows($sql);
					if($check < 1){
						?><tr>
							<th colspan="6">Report Not Found</th>
						</tr>
					<?php } 
					else{
						$no = 0;
						while($data = mysqli_fetch_array($sql)){
							$no++;?>
							<tr>
								<td><?php echo $no; ?></td>
								<td><?php echo $data['staff_student_id']; ?></td>
								<td><?php echo $data['category']; ?></td>
								<td><?php echo $data['incident_date']; ?></td>
								<td><?php echo $data['status'];?></td>
								<td><form id="myform<?php echo $no;?>" action="moreDetails.php" method="POST">
									<input type="hidden" name="detail" value="MORE DETAILS" style="background: #34495E; color: white;">
									<input type="hidden" value="<?php echo $data['id_report']; ?>" name="id_report">
									<img onclick="$('#myform<?php echo $no;?>').submit();" src="https://img.icons8.com/external-neu-royyan-wijaya/24/000000/external-detail-neu-users-neu-royyan-wijaya.png" title="More Details"/>
									<img onclick="if (confirm('Are you sure you want to delete?')) {$.post('delete.php',{id_report: '<?php echo $data['id_report']; ?>'},function(data,status){alert(data);location.reload();});}" src="https://img.icons8.com/material-outlined/24/000000/delete-trash.png" title="Delete"/>
									
									<?php
									if($data['hide'] == 0){
										?> <img onclick="if (confirm('Are you sure you want to hide this report?'))$.post('hide.php',{hide: '<?php echo '1'; ?>', id_report: '<?php echo $data['id_report']; ?>'},function(data,status){alert(data); location.reload(); });" src="https://img.icons8.com/material-outlined/24/000000/visible.png" title="Hide/Unhide"/> <?php 
									} 
									else {
										?> <img <img onclick="if (confirm('Are you sure you want to unhide this report?'))$.post('hide.php',{hide: '<?php echo '0'; ?>', id_report: '<?php echo $data['id_report']; ?>'},function(data,status){alert(data); location.reload();});"src="https://img.icons8.com/ios-glyphs/24/000000/closed-eye.png"/> <?php
									} ?>
								</form></td>
							</tr> <?php
						}
					} ?>
		</tbody>
		</table>
</div>

</body>
</html>
<?php }
	else{
		?> Go to <a href="index.php">Main Page</a><?php
	} ?>