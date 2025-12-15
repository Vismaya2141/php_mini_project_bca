<?php
ob_start();
include("../Assets/Connection/Connection.php");
include("Sessionvalidation.php");
//session_start();
$sel="select * from tbl_travelagency where agency_id=".$_SESSION["tid"];
$result=$conn->query($sel);
$row=$result->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>HomePage</title>
</head>

<!--<body>
Welcome <?php echo $row["agency_name"];?>
<a href="NewTravelAgency.php">New Travel Agency</a><br/>
<a href="../Guest/Logout.php">Logout</a>
</body>
</html>
author: W3layouts
author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE html>
<html lang="en">
<head>
<title>Manzzil</title>
<!-- for-mobile-apps -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Client Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
	
	<!-- css files -->
    <link href="../Assets/Template/Main/css/bootstrap.css" rel='stylesheet' type='text/css' /><!-- bootstrap css -->
    <link href="../Assets/Template/Main/css/style.css" rel='stylesheet' type='text/css' /><!-- custom css -->
	<link href="../Assets/Template/Main/css/css_slider.css" type="text/css" rel="stylesheet" media="all">
    <link href="../Assets/Template/Main/css/font-awesome.min.css" rel="stylesheet"><!-- fontawesome css -->
	<!-- //css files -->
	
	<!-- google fonts -->
	<link href="//fonts.googleapis.com/css?family=Montserrat:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">
	<!-- //google fonts -->
	
</head>
<body>

<!-- header -->
<header>
	<div class="top-head container">
		<div class="ml-auto text-right right-p">
			<ul>
				<li class="mr-3">
					<span class="fa fa-phone"></span>+91 6282210524</li>
				
			</ul>
		</div>
	</div>
	<div class="container">
		<!-- nav -->
		<nav class="py-3 d-lg-flex">
			<div id="logo">
				<h1> <a href="index.html"><span class="fa fa-free-code-camp"></span> Manzzil </a></h1>
			</div>
			<label for="drop" class="toggle"><span class="fa fa-bars"></span></label>
			<input type="checkbox" id="drop" />
			<ul class="menu ml-auto mt-1">
				<li class="active"><a href="Homepage.php">Home</a></li>
				<li class=""><a href="MyProfile.php">My Profile</a></li>
				<li class=""><a href="AgencyBooking.php">Booking</a></li>
                <li class=""><a href="../Guest/Logout.php">Log Out</a></li>
			</ul>
		</nav>
		<!-- //nav -->
	</div>
</header>
<!-- //header -->

<!-- banner -->
<div class="banner" id="home">
	<div class="layer">
		<div class="container">
			<div class="row">
				<div class="col-md-6 banner-text-w3ls">
					<!-- banner slider-->
					<div class="csslider infinity" id="slider1">
						<input type="radio" name="slides" checked="checked" id="slides_1" />
						<input type="radio" name="slides" id="slides_2" />
						<input type="radio" name="slides" id="slides_3" />
						<ul class="banner_slide_bg">
							<li>
								<div class="container-fluid">
									<div class="w3ls_banner_txt">
										<h3 class="b-w3ltxt text-capitalize mt-md-4">Kochi</h3>
										<h4><span class="fa fa-ils" aria-hidden="true"></span>from</h4>
									<p><span class="fa fa-inr" aria-hidden="true"></span>1000<p>
									</div>
								</div>
							</li>
							<li>
								<div class="container-fluid">
									<div class="w3ls_banner_txt">
										<h3 class="b-w3ltxt text-capitalize mt-md-4">Varkala</h3>
										<h4><span class="fa fa-ils" aria-hidden="true"></span>from </h4>
									<p><span class="fa fa-inr" aria-hidden="true"></span>1200<p>
										
									</div>
								</div>
							</li>
							<li>
								<div class="container-fluid">
									<div class="w3ls_banner_txt">
										<h3 class="b-w3ltxt text-capitalize mt-md-4">Wayanad</h3>
										<h4><span class="fa fa-ils" aria-hidden="true"></span>from </h4>
										<p><span class="fa fa-inr" aria-hidden="true"></span>1400<p>
									</div>
								</div>
							</li>
						</ul>
						<div class="navigation">
							<div>
								<label for="slides_1"></label>
								<label for="slides_2"></label>
								<label for="slides_3"></label>
							</div>
						</div>
					</div>
					<!-- //banner slider-->
				</div>
				<!-- <div class="col-md-6 px-lg-3 px-0">
					<div class="banner-form-w3 ml-lg-5">
						<div class="padding">
							<form action="#" method="post">
								<h5 class="mb-3">Search Our Tours</h5>
								<div class="form-style-w3layout">
								<input placeholder="Search Location" name="name" type="text" required="">
					            <input placeholder="Price Range" name="name" type="text" required="">
									<button Class="btn"> Search</button>
									
								</div>
							</form>
						</div>
					</div>
				</div> -->
			</div>
		</div>
	</div>
</div>
