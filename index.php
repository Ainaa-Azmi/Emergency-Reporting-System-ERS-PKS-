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

.glow {
	border: 0.2rem solid #fff;
    border-radius: 2rem;
    padding: 0.4em;
    box-shadow: 0 0 .2rem #fff,
              0 0 .2rem #fff,
              0 0 2rem #800000,
              0 0 0.8rem #800000,
              0 0 2.8rem #800000,
              inset 0 0 1.3rem #800000;
    font-size: 20px;
    color: black;
    text-align: center;
    animation: glow 1s ease-in-out infinite alternate;
}

@-webkit-keyframes glow {
  from {
    text-shadow: 0 0 10px #fff, 0 0 20px #fff, 0 0 30px #FFFFFF, 0 0 40px #FFFFFF, 0 0 50px #FFFFFF, 0 0 60px #FFFFFF, 0 0 70px #FFFFFF;
  }
  
  to {
    text-shadow: 0 0 20px #fff, 0 0 30px #FFFFFF, 0 0 40px #FFFFFF, 0 0 50px #FFFFFF, 0 0 60px #FFFFFF, 0 0 70px #FFFFFF, 0 0 80px #FFFFFF;
  }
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
		<div class="title"><marquee class = "glow" >EMERGENCY REPORTING SYSTEM FOR PKS</marquee></div>
			<div class="pilihan">
				<div>
					<center><button class="button" onclick="document.location='residentLogin.php'">PKS RESIDENTS</button></center>
				</div>
				<div class="jarak">
					<center><button class="button" onclick="document.location='visitorLogin.php'">VISITOR</button></center>
				</div>
				<div class="jarak">
					<center><button class="button" onclick="document.location='adminLogin.php'">ADMIN</button></center>
				</div>
			</div>
		</div>
	</div>
	
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>