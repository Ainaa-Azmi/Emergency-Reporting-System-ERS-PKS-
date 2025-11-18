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

#myImg {
  border-radius: 5px;
  cursor: pointer;
  transition: 0.3s;
}

#myImg:hover {opacity: 0.7;}

.modal {
  display: none;
  position: fixed;
  z-index: 1;
  padding-top: 100px;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgb(0,0,0);
  background-color: rgba(0,0,0,0.9);
}

.modal-content {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 700px;
}

#caption {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 700px;
  text-align: center;
  color: #ccc;
  padding: 10px 0;
  height: 150px;
}

.modal-content, #caption {
  animation-name: zoom;
  animation-duration: 0.6s;
}

@keyframes zoom {
  from {transform:scale(0)}
  to {transform:scale(1)}
}

.close {
  position: absolute;
  top: 15px;
  right: 35px;
  color: #f1f1f1;
  font-size: 40px;
  font-weight: bold;
  transition: 0.3s;
}

.close:hover,
.close:focus {
  color: #bbb;
  text-decoration: none;
  cursor: pointer;
}

@media only screen and (max-width: 700px){
  .modal-content {
    width: 100%;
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
	<div><h2 align="center">MORE DETAILS</h2></div>
	<table class="table table-striped">
	  <thead>
	  <tbody>
		<?php
			$sql = mysqli_query($conn, "select * from report where id_report = '". @$_POST['id_report']."'") or die (mysqli_error($conn));
			while($data = mysqli_fetch_array($sql)){
			?>
					<tr>
						<th scope="col">STATUS</th>
						<td><?php echo $data['status']; ?></td>
					</tr>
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
					<tr>
						<th scope="col">FILE</th>
						<td><img id="myImg" src="img/<?php echo $data['file']; ?>" width="120px" height="100px"/>
							<div id="myModal" class="modal">
								<span class="close">&times;</span>
								<img class="modal-content" id="img01">
								<div id="caption"></div>
							</div>
						</td>
					</tr>
					<tr>
						<th scope="col">ACTION</th>
						<td><form action="" method="POST">
						<?php if($data['status']== "COMPLETE"){
							?> <input type="submit" name="pending" value="NOT TAKEN" style="background: #F7DC6F; color: white;"><?php
						} else if($data['status']== "PENDING" ){
							?><input type="submit" name="complete" value="TAKEN" style="background: #A93226; color: white;"><?php
						}?>
						<input type="hidden" value="<?php echo $data['id_report']; ?>" name="id_report">
						</form></td>
						<?php
						$complete = @$_POST['complete'];
						$pending = @$_POST['pending'];
						$del_id = @$_POST['id_report'];
						if($complete){
							mysqli_query($conn, "UPDATE `report` SET `status`='COMPLETE' WHERE status= 'PENDING' AND id_report=$del_id") or die (mysqli_error($conn));
						}
						if($pending){
							mysqli_query($conn, "UPDATE `report` SET `status`='PENDING' WHERE status= 'COMPLETE' AND id_report=$del_id") or die (mysqli_error($conn));
						}
						?>
					</tr>
		
				<?php }
			?>
		</thead>
	  </tbody>
	</table>
</div>
<script>
		var modal = document.getElementById("myModal");
		var img = document.getElementById("myImg");
		var modalImg = document.getElementById("img01");
		var captionText = document.getElementById("caption");
		img.onclick = function(){
			modal.style.display = "block";
			modalImg.src = this.src;
			captionText.innerHTML = this.alt;
		}
		var span = document.getElementsByClassName("close")[0];
		span.onclick = function() {
			modal.style.display = "none";
		}
</script>
</body>
</html>
<?php } else{
	?> Go to <a href="index.php">Main Page</a><?php
}?>