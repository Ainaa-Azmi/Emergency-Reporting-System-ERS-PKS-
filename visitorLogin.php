<?php
@session_start();
if(isset($_SESSION['Visitor_Login']) && $_SESSION['Visitor_Login']==true){
	header("location:formVisitor.php");
}
include "inc/connection.php";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>ERT PKS</title>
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
    <a href = "index.php"class="navbar-brand" href="#"><img src="logo.jpeg" width="130px"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="index.php">HOME</a>
        </li>
		<li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            CONTACT
          </a>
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
	<div class="title">ENTER YOUR IC NUMBER</div>
	
	<div class="pilihan">
	<form action="" method="post">
		<div>
			<center><input type="text" name="no" placeholder="IC Number" class="lg"></center>
		</div>
		
		<div class="jarak">
			<center><input type="submit" name="login" value="NEXT" class="button"></center>
		</div>
	</form>
	</div>
	
	<?php
	$no = @$_POST['no'];
	$login = @$_POST['login'];
	if($login){
		if($no == ""){
			?><script type="text/javascript">alert("Please enter your IC Number");</script><?php
		} else if(!preg_match('/^[0-9]*$/', $no)){
			?> <script type="text/javascript"> alert("IC Number only can be filled with a number");
			window.location.href = "visitorLogin.php";
			</script>
		<?php
		} else if(strlen ($no) != 12){
				?> <script type="text/javascript"> alert("IC Number must contain 12 digits");
				window.location.href = "visitorLogin.php";
				</script>
			<?php
		} else{
			$_SESSION['Visitor_Login']=true;
			$_SESSION['ic_no'] = $no;
			header("Location: formVisitor.php");
			exit();
		}
	}
	?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>