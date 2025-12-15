<?php
ob_start();
include("../Assets/Connection/Connection.php");
//session_start();
include("Sessionvalidation.php");
//include("Head.php");
$sel="select * from tbl_user where user_id=".$_SESSION["uid"];
$result=$conn->query($sel);
$row=$result->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>TravelGuide</title>
</head>

<!--<body>
Welcome <?php echo $row["user_name"];?>
<a href="../Guest/Logout.php">Logout</a><br />
<a href="MyProfile.php">MyProfile</a><br />
<a href="ViewHotels.php">ViewHotels</a>
<table width="200" border="1">
  <tr>
    <td>Welcome</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><a href="MyProfile.php">Profile</a></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><a href="EditProfile.php">EditProfile</a></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><a href="ChangePassword.php">ChangePassword</a></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>/*
</body>
</html>
<!--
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
	<style>
        .g-img{
            height: 250px !important;
            width: 100% !important;
    object-fit: cover;
        }
    </style>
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
				<li class="active"><a href="HomePage.php">Home</a></li>
				<li class=""><a href="MyProfile.php">My Profile</a></li>
				<li class=""><a href="MyBooking.php">My Booking</a></li>
				<!-- <li class=""><a href="ViewTravelAgency.php">Travel Agency</a></li> -->
                <!-- <li class=""><a href="ViewVehicle.php">Vehicle</a></li> -->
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
									
								</div> -->
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- //banner -->
 <!-- banner-bottom -->
 <section class="some-content py-5" id="about">
        <div class="container py-md-5">
            <div class="row about-vv-top mt-2">
                <div class="col-lg-6 about-info">
                    <h4 class="title-hny  mb-md-5">Adventure awaits – let's explore together</h4>
                    <p>We are a team of passionate travel experts committed to delivering exceptional travel experiences. Whether you're planning a romantic getaway, a family adventure, or a solo exploration, we tailor every journey to meet your unique needs and preferences.</p>
                    
                    </div>

                </div>
                <div class="col-lg-6 about-img mt-md-4 mt-sm-4">
                    <img src="images/ab1.jpg" class="img-fluid" alt="">
                </div>

            </div>
        </div>
    </section>
    <!-- //banner-bottom-->
	<!-- services -->
<section class="services py-5" id="services">
	<div class="container py-md-5">
	<h3 class="heading text-center mb-3 mb-sm-5">Our services</h3>
		<div class="row service-grid-grids text-center">
			<div class="col-lg-4 col-md-6 service-grid service-grid1 mb-4">
				<div class="service-icon">
					<span class="fa fa-h-square"></span>
				</div>
				<h4 class="mt-3">Best hotels</h4>
				<p class="mt-3">Best hotels offer luxurious comfort, exceptional amenities, and personalized services for an unforgettable stay.</p>
			</div>
			<div class="col-lg-4 col-md-6 service-grid service-grid2 mb-4">
				<div class="service-icon">
					<span class="fa fa-glide-g"></span>
				</div>
				<h4 class="mt-3">Travel Agencies</h4>
				<p class="mt-3">A travel agency provides expert services in planning, booking, and managing travel experiences, ensuring convenience and tailored itineraries for individuals and groups.</p>
			</div>
			
			<div class="col-lg-4 col-md-6 service-grid service-grid3 mb-4">
				<div class="service-icon">
                <span class="fa fa-car"></span>

				</div>
				<h4 class="mt-3">Vehicles</h4>
				<p class="mt-3">Vehicles offering reliable transportation options such as cars to ensure seamless travel experiences for clients.</p>
			</div>
		</div>
		<div class="row mt-5">
			<div class="col-md-6 p-md-0 mb-4">
				<div class="bg-image-left">	
					<h4>Kochi Tours</h4>
				</div>
			</div>
			<div class="col-md-6 p-md-0 mb-4">
				<div class="bg-image-right">
					<h4>Wayanad Tours</h4>
				</div>
				<div class="row">
					<div class="col-md-6 pr-md-0">
						<div class="bg-image-bottom1">
							<h4>Kumarakom Tours</h4>
						</div>
					</div>
					<div class="col-md-6 pl-md-0">
						<div class="bg-image-bottom2">
							<h4>Munnar Tours</h4>
						</div>
					</div>
				</div>	
			</div>	
		</div>		
	</div>		
</section>
<!-- //services -->
 <!-- stats -->
    <!-- <section class="stats" id="stats">
	<div class="layer py-md-5 py-5">
        <div class="container py-lg-5 py-md-3">
            <div class="row stat-grids">
                <div class="col-lg-6 stats-left">
                    <h3 class="heading mb-4 text-li">Years in the field</h3>
                    <p class="mb-3">Integer pulvinar leo id viverra feugiat. Pellentesque libero justo, semper at tempus vel, ultrices in ligula. Nulla sollicit sed.</p>
                    <h4><span>15+</span> Years of Experience</h4>
                </div>
                <div class="col-lg-6 grid1 stats-right mt-lg-0 mt-4 pl-5">
                    <div class="row">
                        <div class="col-sm-4 col-6 mb-4">
                            <p class="text-li">Travel joy</p>
                            <h4 class="text-wh">12k</h4>
                            <span class="fa fa-users mr-2"></span>
                        </div>
                        <div class="col-sm-4 col-6 mb-4">
                            <p>world tours</p>
                            <h4>15k</h4>
                            <span class="fa fa-tasks mr-2"></span>
                        </div>
                        <div class="col-sm-4 col-6 mb-4">
                            <p>city tours</p>
                            <h4>25k</h4>
                            <span class="fa fa-files-o mr-2"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		</div>
    </section> -->
    <!-- //stats -->
<!-- Team  -->
<!-- <section class="team py-5" id="team">
    <div class="container py-md-5">
		<h3 class="heading text-center mb-3 mb-sm-5">Our Guides</h3>
        <div class="row">
			<div class="team-grid col-lg-3 col-sm-6 mb-5">
				<img src="Assets/Template/Main/images/t1.jpg" class="" alt="" />
				<div class="team-info text-center">
					<h3 class="e">Tyson Amery</h3>
					<span class="">Manager</span>
				</div>
			</div>
			<div class="team-grid col-lg-3 col-sm-6  mb-5">
				<img src="Assets/Template/Main/images/t2.jpg" class="" alt="" />
				<div class="team-info text-center">
					<h3 class="">Stas Melnik</h3>
					<span class="">director</span>
				</div>
			</div>
			<div class="team-grid col-lg-3 col-sm-6  mb-5">
				<img src="Assets/Template/Main/images/t3.jpg" class="" alt="" />
				<div class="team-info text-center">
					<h3 class="">Lise Laurie</h3>
					<span class="">Instructor</span>
				</div>
			</div>
			<div class="team-grid col-lg-3 col-sm-6  mb-5">
				<img src="Assets/Template/Main/images/t4.jpg" class="" alt="" />
				<div class="team-info text-center">
					<h3 class="">Effie Eleanora</h3>
					<span class="">manager</span>
				</div>
			</div>
        </div>
    </div>
</section> -->
<!-- //Team -->

 <!-- Gallery -->
 <section class="gallery py-5" id="gallery">
        <div class="container py-md-5">
            <div class="header mb-3 mb-sm-5 text-center">
               <h3 class="heading text-center mb-3 mb-sm-5">Tour Gallery</h3>
                <div class="row news-grids text-center">
                    <?php
                    $select = "select * from tbl_destination";
                     $result = $conn->query($select);
                    while($data=$result->fetch_assoc())
                    {
                    ?>
                    <div class="col-md-4 gal-img">
                        <a href="#gal1"><img src="../Asset/Files/User/<?php echo $data["destination_photo"]?>" alt="news image" class="img-fluid g-img" height="50"><span> <?php echo $data["destination_name"]?></span></a>
                        <!-- <a href="#gal2"><img src="Assets/Template/Main/images/g2.jpg" alt="news image" class="img-fluid"><span>Family</span></a> -->

                    </div>
                    <!-- <div class="col-md-4 gal-img">
                        <a href="#gal3"><img src="Assets/Template/Main/images/g3.jpg" alt="news image" class="img-fluid"><span>Holidays</span></a>
                        <a href="#gal4"><img src="Assets/Template/Main/images/g4.jpg" alt="news image" class="img-fluid"><span>Adventure</span></a>
                    </div>
                    <div class="col-md-4 gal-img">
                        <a href="#gal5"><img src="Assets/Template/Main/images/g5.jpg" alt="news image" class="img-fluid"><span>Luxury</span></a>
                        <a href="#gal6"><img src="Assets/Template/Main/images/g6.jpg" alt="news image" class="img-fluid"><span>Romantic</span></a>
                    </div> -->
                    <?php
                    }
                    ?>
                </div>
            </div>
            <!-- popup-->
            <!-- <div id="gal1" class="pop-overlay animate">
                <div class="popup">
                    <img src="Assets/Template/Main/images/g1.jpg" alt="Popup Image" class="img-fluid" />
                    <p class="mt-4">Nulla viverra pharetra se, eget pulvinar neque pharetra ac int. placerat placerat dolor.</p>
                    <a class="close" href="#gallery">&times;</a>
                </div>
            </div> -->
            <!-- //popup -->

            <!-- popup-->
            <!-- <div id="gal2" class="pop-overlay animate">
                <div class="popup">
                    <img src="Assets/Template/Main/images/g2.jpg" alt="Popup Image" class="img-fluid" />
                    <p class="mt-4">Nulla viverra pharetra se, eget pulvinar neque pharetra ac int. placerat placerat dolor.</p>
                    <a class="close" href="#gallery">&times;</a>
                </div>
            </div> -->
            <!-- //popup -->
            <!-- popup-->
            <!-- <div id="gal3" class="pop-overlay animate">
                <div class="popup">
                    <img src="Assets/Template/Main/images/g3.jpg" alt="Popup Image" class="img-fluid" />
                    <p class="mt-4">Nulla viverra pharetra se, eget pulvinar neque pharetra ac int. placerat placerat dolor.</p>
                    <a class="close" href="#gallery">&times;</a>
                </div>
            </div> -->
            <!-- //popup3 -->
            <!-- popup-->
            <!-- <div id="gal4" class="pop-overlay animate">
                <div class="popup">
                    <img src="Assets/Template/Main/images/g4.jpg" alt="Popup Image" class="img-fluid" />
                    <p class="mt-4">Nulla viverra pharetra se, eget pulvinar neque pharetra ac int. placerat placerat dolor.</p>
                    <a class="close" href="#gallery">&times;</a>
                </div>
            </div> -->
            <!-- //popup -->
            <!-- popup-->
            <!-- <div id="gal5" class="pop-overlay animate">
                <div class="popup">
                    <img src="Assets/Template/Main/images/g5.jpg" alt="Popup Image" class="img-fluid" />
                    <p class="mt-4">Nulla viverra pharetra se, eget pulvinar neque pharetra ac int. placerat placerat dolor.</p>
                    <a class="close" href="#gallery">&times;</a>
                </div>
            </div> -->
            <!-- //popup -->
            <!-- popup-->
            <!-- <div id="gal6" class="pop-overlay animate">
                <div class="popup">
                    <img src="Assets/Template/Main/images/g6.jpg" alt="Popup Image" class="img-fluid" />
                    <p class="mt-4">Nulla viverra pharetra se, eget pulvinar neque pharetra ac int. placerat placerat dolor.</p>
                    <a class="close" href="#gallery">&times;</a>
                </div>
            </div> -->
            <!-- //popup -->
        </div>
    </section>
    <!--// gallery -->
	
<!-- destinations -->
<section class="destinations py-5" id="destinations">
	<div class="container py-md-5">
		  <h3 class="heading text-center mb-3 mb-sm-5">Tour Prices</h3>
		<div class="row inner-sec-w3layouts-w3pvt-lauinfo">
        <?php
                    $select = "select * from tbl_district";
                    $result = $conn->query($select);
                    while($data=$result->fetch_assoc())
                    {
                    ?>
			<div class="col-md-3 col-sm-6 col-6 destinations-grids text-center mb-4">
				<div class="image-position position-relative">
					<img src="../Assets/Files/User/<?php echo $data["district_img"]?>" class="img-fluid g-img" alt="">
					
				</div>
				<div class="destinations-info">
					<div class="caption mb-lg-3">
						<h4><?php echo $data["district_name"]?></h4>
						<a href="#destination-res" onclick="getDest(<?php echo $data['district_id']?>)">Destination</a>
					</div>
				</div>
			</div>
            <?php
            }
            ?>
		</div>
	</div>
</section>
<div id="destination-res">

</div>
<!-- destinations -->
 <!--/testimonials -->
    <section class="testimonials py-5" id="testimonials">
        <div class="container py-md-5">
                <h3 class="heading heading1 text-center mb-3 mb-sm-5"> Client Reviews</h3>
            <div class="row">
                <div class="col-lg-4 col-sm-6 test-info text-left mb-4">
                    <p><span class="fa fa-quote-left"></span> The team was knowledgeable and patient, helping us choose the best package for our budget. We’ll definitely use their services again! <span class="fa fa-quote-right"></span></p>
                    <div class="test-img text-right mb-3">
                        <img src="Assets/Template/Main/images/te1.jpg" class="img-fluid" alt="user-image">
                    </div>
                    <h3 class="my-md-2 my-3 text-right">Dominic</h3>

                   
                </div>
                <div class="col-lg-4 col-sm-6 test-info text-left mb-4">
                <p><span class="fa fa-quote-left"></span> The travel agency arranged unique experiences we wouldn’t have found on our own. It was a dream trip come true! <span class="fa fa-quote-right"></span></p>

                    <div class="test-img text-right mb-3">
                        <img src="Assets/Template/Main/images/te2.jpg" class="img-fluid" alt="user-image">
                    </div>
                    <h3 class="my-md-2 my-3 text-right"> Kalyani</h3>

                   
                </div>
                <div class="col-lg-4 col-sm-6 test-info text-left gap1 mb-4">
                <p><span class="fa fa-quote-left"></span> They offered competitive pricing and made the entire process so simple. Everything went off without a hitch! <span class="fa fa-quote-right"></span></p>
                <div class="test-img text-right mb-3">
                        <img src="Assets/Template/Main/images/te3.jpg" class="img-fluid" alt="user-image">
                    </div>
                    <h3 class="my-md-2 my-3 text-right">Swetha</h3>

                </div>
            </div>
        </div>
    </section>
    <!--//testimonials -->
<!-- Contact -->
<!-- <section class="contact py-5" id="contact">
	<div class="container py-md-5">
			  <h3 class="heading text-center mb-3 mb-sm-5"> Get In Touch with us</h3>
			<ul class="list-unstyled row text-center mt-lg-5 mt-4 px-lg-5">
                <li class="col-md-4 col-sm-6 adress-w3pvt-info mb-4">
                    <div class=" adress-icon">
                        <span class="fa fa-map-marker"></span>
                    </div>

                    <h6>Location</h6>
                    <p>The company name
                        <br>Addison Township, IL, USA. </p>
                </li>

                <li class="col-md-4 col-sm-6 adress-w3pvt-info mb-4">
                    <div class="adress-icon">
                        <span class="fa fa-envelope-open-o"></span>
                    </div>
                    <h6>Phone & Email</h6>
                    <p>+(122) 123 456 7890</p>
                    <a href="mailto:info@example.com" class="mail">info@examplemail.com</a>
                </li>
				 <li class="col-md-4 col-sm-6 adress-w3pvt-info mb-4">
                    <div class="adress-icon">
                        <span class="fa fa-building"></span>
                    </div>
                    <h6>our branches</h6>
                    <p>india</p>
					 <p>china</p>
                   
                </li>
            </ul>
			
			<div class="contact-grids mt-5">
				<div class="row">
					<div class="col-lg-6 col-md-6 contact-left-form">
						<form action="#" method="post">
							<div class=" form-group contact-forms">
							  <input type="text" class="form-control" placeholder="Name" required="">
							</div>
							<div class="form-group contact-forms">
							  <input type="email" class="form-control" placeholder="Email" required="">
							</div>
							<div class="form-group contact-forms">
							  <input type="text" class="form-control" placeholder="Phone" required=""> 
							</div>
							<div class="form-group contact-forms">
							  <textarea class="form-control" placeholder="Message" rows="3" required=""></textarea>
							</div>
							<button class="btn btn-block sent-butnn">Send</button>
						</form>
					</div>
					<div class="col-lg-6 col-md-6 contact-right pl-lg-5">
						 <img src="Assets/Template/Main/images/c1.jpg" class="img-fluid" alt="user-image">
						
					</div>
				</div>
			</div>
	</div>
</section> -->
<!-- //Contact -->
   <!-- map -->	
<div class="map p-2">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d170194.37991180506!2d76.03699241088556!3d10.850516260667022!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b088f8cbfe2c79f%3A0x2b9f2ac16813d3cf!2sKerala%2C+India!5e0!3m2!1sen!2sin!4v1692204430134" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
<!-- //map -->

<!-- //contact us -->


 <!-- footer -->
    <footer class="footer-content py-3">
        <div class="container py-md-3">
            <div class="footer-top text-center">
                <h2>
                    <a class="navbar-brand pt-3 mb-3" href="index.html">
                        <span class="fa fa-free-code-camp"></span> Manzzil
                    </a>
                </h2>
            </div>
            <div class="row footer-top-inner-vv">
                <div class="col-lg-3 col-sm-6 mt-lg-0 mt-4">
                    <div class="footer-lavi">
                        <h3 class="mb-3 lavi_title">Links</h3>
                        <hr>
                        <ul class="list-info-lavi">
                            <li>
                                <a href="#about"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Our Mission
                                </a>
                            </li>
                            <li>
                                <a href="#gallery"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Latest Tours
                                </a>
                            </li>
                            <li>
                                <a href="#"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Explore
                                </a>
                            </li>
                            <li>
                                <a href="#contact"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Find us
                                </a>
                            </li>
                            <!-- <li>
                                <a href="#"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Privacy Policy
                                </a>
                            </li> -->
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mt-lg-0 mt-4">
                    <div class="footer-lavi">
                        <h3 class="mb-3 lavi_title">Navigation</h3>
                        <hr>
                        <ul class="list-info-lavi">
                            <li>
                                <a href="HomePage.php"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Home
                                </a>
                            </li>
                            <li>
                                <a href="#about"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    About Us
                                </a>
                            </li>
                            <li>
                                <a href="#services"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                   More services
                                </a>
                            </li>
                            <!-- <li>
                                <a href="#team"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Team
                                </a>
                            </li> -->
                            <!-- <li>
                                <a href="#contact"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Contact Us
                                </a>
                            </li> -->
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mt-lg-0 mt-4">
                    <div class="footer-lavi">
                        <h3 class="mb-3 lavi_title">Customer Care</h3>
                        <hr>
                        <ul class="list-info-lavi">
                            <li>
                                <a href="#about"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Our Mission
                                </a>
                            </li>
                            <li>
                                <a href="#gallery"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Latest Tours
                                </a>
                            </li>
                            <li><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                <a href="#services">
                                    Explore
                                </a>
                            </li>
                            <li>
                                <a href="#contact"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Find us
                                </a>
                            </li>
                            <!-- <li>
                                <a href="#"><span class="fa fa-angle-double-right" aria-hidden="true"></span>
                                    Privacy Policy
                                </a>
                            </li> -->
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mt-lg-0 mt-4">
                    <div class="footer-lavi">
                        <h3 class="mb-3 lavi_title">Contact Us</h3>
                        <hr>
                        <div class="last-vv-contact">
                            <p>manzzil@gmail.com</p>
                        </div>
                        <div class="last-vv-contact my-2">
                            <p>+91 6282210524</p>
                        </div>
                        <!-- <div class="last-vv-contact">
                            <p>+ 90 nsequursu dsdesdc,
                                <br> Honey Street 049436.</p>
                        </div> -->
                    </div>
                </div>

            </div>

        </div>
        <!-- //footer bottom -->
    </footer>
    <!-- //footer -->
   <!-- copyright -->
<div class="copy-right-top">
	<p class="copy-right text-center pt-2">&copy; 2019 Trip Spot. All Rights Reserved | Design by
		<a href="http://w3layouts.com/"> W3layouts </a>
	</p>
</div>

<div class="copy-right-top">
	<p class="copy-right text-center py-2">Distributed by
		<a href="https://themewagon.com/"> Themewagon </a>
	</p>
</div>

	
	
<!-- move top -->
<div class="move-top text-right">
	<a href="#home" class="move-top"> 
		<span class="fa fa-angle-up  mb-3" aria-hidden="true"></span>
	</a>
</div>
<!-- move top -->

<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getDest(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxDestination.php?did=" + did,
      success: function (result) {

        $("#destination-res").html(result);
      }
    });
  }

</script>

</body>
</html>
<?php
ob_flush();
//include("Foot.php");
?>