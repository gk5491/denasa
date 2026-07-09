<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="refresh" content="8;url=http://denasaindia.com" />
    <title>Denasa Buildcon</title>

    <!-- Favicon -->
    <link rel="icon" href="images/favicon.png" type="image/x-icon" />
    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- Animate CSS -->
    <link href="vendors/animate/animate.css" rel="stylesheet">
    <!-- Icon CSS-->
	<link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <!-- Camera Slider -->
    <link rel="stylesheet" href="vendors/camera-slider/camera.css">
    <!-- Owlcarousel CSS-->
	<link rel="stylesheet" type="text/css" href="vendors/owl_carousel/owl.carousel.css" media="all">

    <!--Theme Styles CSS-->
	<link rel="stylesheet" type="text/css" href="css/style.css" media="all" />

    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="js/html5shiv.min.js"></script>
    <script src="js/respond.min.js"></script>
	 <![endif]-->
	<script>
	ProgressCountdown(7, 'pageBeginCountdown', 'pageBeginCountdownText');
   function ProgressCountdown(timeleft, bar, text) {
  return new Promise((resolve, reject) => {
    var countdownTimer = setInterval(() => {
      timeleft--;

      document.getElementById(bar).value = timeleft;
      document.getElementById(text).textContent = timeleft;

      if (timeleft <= 0) {
        clearInterval(countdownTimer);
        resolve(true);
      }
    }, 1000);
  });
}
	</script>
 
</head>
<body>
    <!-- Preloader -->
    <div class="preloader"></div>

	
	<!-- Top Header_Area -->
	<section class="top_header_area">
	    <div class="container">
            <ul class="nav navbar-nav top_nav">
                <li><a href="#"><i class="fa fa-phone"></i>+91 20 27655844 </a></li>
                <li><a href="#"><i class="fa fa-envelope-o"></i>info@denasaindia.com</a></li>
                
            </ul>
            <ul class="nav navbar-nav navbar-right social_nav">
                <li><a href="https://www.facebook.com/denasaindia/"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                
                <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
            </ul>
	    </div>
	</section>
	<!-- End Top Header_Area -->

	<!-- Header_Area -->
    <nav class="navbar navbar-default header_aera" id="main_navbar">
        <div class="container">
            <!-- searchForm -->
            <div class="searchForm">
                <form action="#" class="row m0">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-search"></i></span>
                        <input type="search" name="search" class="form-control" placeholder="Type & Hit Enter">
                        <span class="input-group-addon form_hide"><i class="fa fa-times"></i></span>
                    </div>
                </form>
            </div><!-- End searchForm -->
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="col-md-2 p0">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#min_navbar">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="index.html"><img src="images/logo.png" alt=""></a>
                </div>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="col-md-10 p0">
                <div class="collapse navbar-collapse" id="min_navbar">
                    <ul class="nav navbar-nav navbar-right">
                        
							<li><a href="index.html">Home</a></li>
                            <li><a href="about.html">About Us</a></li>
							<li><a href="Projects.html">Projects</a></li>
							<li class="dropdown submenu">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Gallery</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="gallery.html">Projects Work</a></li>
                                        <li><a href="gallery_mep.html">MEP Work</a></li>
                                    </ul>
                                </li>
							 
							  <li><a href="client.html">Clientele</a></li>
							<li><a href="certificates.html">Certificates </a></li>                        
						<li><a href="careers.html">Careers</a></li>
						<li><a href="contact.html">Contact</a></li>
                        
                    </ul>
                </div><!-- /.navbar-collapse -->
            </div>
        </div><!-- /.container -->
    </nav>
	<!-- End Header_Area -->
	<!-- End Header_Area -->
    <!-- Banner area -->
    <section class="banner_area" data-stellar-background-ratio="0.5">
        <h2>Contact Us</h2>
        <ol class="breadcrumb">
            <li><a href="index.html">Home</a></li>
            <li><a href="#" class="active">Contact Us</a></li>
        </ol>
    </section>
    <!-- End Banner area -->
<!--======== our network in india =============-->
        <section class="india-network">
            <div class="container">
                <div class="row">
                   <h2>  </h2>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <!--<div class="map-img wow zoomIn animated" data-wow-delay="2s">
                            <div class="indiaMapOuter">
                                <div class="indiaMapContainer2 indiaMapContainerExport">
                                  <div class="tagContainerHR">
                                    <div class="tagInner">
                                      <div class="stateName"></div>
                                        <div class="outreach" style="display: none;">
                                          <div class="installContainer">
                                            <ul>
                                             <li><span class="span1">Haryana</span></li>
                                            </ul>
                                           </div>
                                         </div>
                                     </div>
                                    </div>
                                    
                                    <div class="tagContainerRAJ">
                                      <div class="tagInner ">
                                        <div class="stateName"></div>
                                          <div class="outreach" style="display: none;">
                                            <div class="installContainer">
                                              <ul>
                                               <li><span class="span1">Rajasthan</span></li>
                                              </ul>
                                            </div>
                                          </div>
                                       </div>
                                    </div>
                                    
                                    <div class="tagContainerGUJ">
                                      <div class="tagInner ">
                                        <div class="stateName"></div>
                                          <div class="outreach" style="display: none;">
                                            <div class="installContainer">
                                              <ul>
                                               <li><span class="span1">Gujrat</span></li>
                                              </ul>
                                            </div>
                                          </div>
                                       </div>
                                    </div>
                                    
                                    <div class="tagContainerMAHA">
                                      <div class="tagInner ">
                                        <div class="stateName"></div>
                                          <div class="outreach" style="display: none;">
                                            <div class="installContainer">
                                              <ul>
                                               <li><span class="span1">Maharashtra</span></li>
                                              </ul>
                                            </div>
                                          </div>
                                       </div>
                                    </div>
                                    
                                    <div class="tagContainerKARNA">
                                      <div class="tagInner ">
                                        <div class="stateName"></div>
                                          <div class="outreach" style="display: none;">
                                            <div class="installContainer">
                                              <ul>
                                               <li><span class="span1">Karnataka</span></li>
                                              </ul>
                                            </div>
                                          </div>
                                       </div>
                                    </div>
                                    
                                    <div class="tagContainerTAM">
                                      <div class="tagInner ">
                                        <div class="stateName"></div>
                                          <div class="outreach" style="display: none;">
                                            <div class="installContainer">
                                              <ul>
                                               <li><span class="span1">Tamil Nadu</span></li>
                                              </ul>
                                            </div>
                                          </div>
                                       </div>
                                    </div>
                                    
                                    <div class="tagContainerTELA">
                                      <div class="tagInner ">
                                        <div class="stateName"></div>
                                          <div class="outreach" style="display: none;">
                                            <div class="installContainer">
                                              <ul>
                                               <li><span class="span1">Telangana </span></li>
                                              </ul>
                                            </div>
                                          </div>
                                       </div>
                                    </div>
                                    
                                    <div class="tagContainerUTTAR">
                                      <div class="tagInner ">
                                        <div class="stateName"></div>
                                          <div class="outreach" style="display: none;">
                                            <div class="installContainer">
                                              <ul>
                                               <li><span class="span1">Uttar Pradesh</span></li>
                                              </ul>
                                            </div>
                                          </div>
                                       </div>
                                    </div>
                                    
                                    <div class="tagContainerUTTARKH">
                                      <div class="tagInner ">
                                        <div class="stateName"></div>
                                          <div class="outreach" style="display: none;">
                                            <div class="installContainer">
                                              <ul>
                                               <li><span class="span1">Uttarkhand</span></li>
                                              </ul>
                                            </div>
                                          </div>
                                       </div>
                                    </div>
                                  </div>
                             </div>
                        </div>-->
                        
                      <div id="map_canvas" style="height:600px; width:100%;">
                      </div>
                        
                    </div>
                    <!--<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <div class="network-title">
                            <h2>Our <span class="nteblue">Network</span><br> in India</h2>
                            <div class="select-box">
                                <select class="form-control">
                                    <option>Select State</option>
                                    <option>Select State1</option>
                                    <option>Select State2</option>
                                    <option>Select State3</option>
                                    <option>Select State4</option>    
                                </select>
                            </div>
                            <button class="btn" type="search">SEARCH</button>
                        </div>
                    </div>-->
                </div>
            </div>
        </section>
    <!-- Map -->

    <!-- End Map -->
	
	



    <!-- All contact Info -->
    <section class="all_contact_info">
        <div class="container">
            <div class="row contact_row">
                <div class="col-sm-6 contact_info">
                    <h2>Contact Info</h2>
					
                    <div class="location">
					<h4>Corporate Office Address</h4><br>
                        <div class="location_laft">
                            <a class="f_location" href="#">location</a>
                            <a href="#">phone</a>
                            <a href="#">fax</a>
                            <a href="#">email</a>
                        </div>
                        <div class="address">
                            <a href="#">C - 3, Sant Tukaram Vyapar Sankul, First Floor, Sector - 24,  <br>  Nigdi, Pune </a>
                            <a href="#">+91-20-27655844</a>
                            <a href="#">+91-20-27655844 </a>
                            <a href="#">info@denasaindia.com</a>
                        </div>
                    </div>
					
					<div class="location">
					<h4>Regional Office Address</h4><br>
                        <div class="location_laft">
                            <a class="f_location" href="#">location</a>
                            <a href="#">phone</a>
                            <a href="#">fax</a>
                            <a href="#">email</a>
                        </div>
                        <div class="address">
                            <a href="#">S.-203, AvadhyaBussiness Temple, <br> South Bopal , Gujarat </a>
                            <a href="#">+91-20-27655844</a>
                            <a href="#">+91-20-27655844 </a>
                            <a href="#">info@denasaindia.com</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 contact_info send_message">
                   
                    <?php
                    $firstname = $_POST[ 'firstname' ];
                    $lastname = $_POST[ 'lastname' ];
                    $emailid = $_POST[ 'emailid' ];
                    $subject = $_POST[ 'subject' ];
                    $website = $_POST[ 'website' ];
                    $message = $_POST[ 'message' ];

                    $to = 'info@denasaindia.com'; // Add your email address inbetween the '' replacing yourname@yourdomain.com - This is where the form will send a message to.
                    $email_subject = $subject;
                    $email_body = "Team,\nThe following person  $firstname  $lastname with $emailid submitted our contact form.\n\n" . "Here are the details:\n\nName:  $firstname  $lastname\n\nEmail: $emailid\n\nWebsite:  $website \n\nMessage:\n$message";
                    $headers = "From: $emailid\n"; // This is the email address the generated message will be from. We recommend using something like noreply@yourdomain.com.
                    $headers .= "Reply-To: $emailid";
                    $result = mail( $to, $email_subject, $email_body, $headers );
                    if ( $result ) {
                    ?>
                    <div align="center">
                        <h3>Your Message Has Been Received!</h3>
                        <p> Thanks for taking the time to fill out our form. You can expect a reply within <strong>24 hours</strong>. <br /> You will redirect on main page in <strong> <progress value="10" max="10" id="pageBeginCountdown"></progress> <span id="pageBeginCountdownText">7 </span></strong> secounds. </p>
                    </div>

                    <?php }else { ?>

                    <div align="center">
                        <h3>Message sending faild !</h3>
                        <p> Thanks for taking the time to fill out our form. You can try again after <strong>few hours</strong>. <br /> You will redirect on main page in <strong> <progress value="10" max="10" id="pageBeginCountdown"></progress> <span id="pageBeginCountdownText">7 </span></strong> secounds. </p>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End All contact Info -->

    <!-- Footer Area -->
    <footer class="footer_area">
        <div class="container">
            <div class="footer_row row">
                <div class="col-md-3 col-sm-6 footer_about">
                    <h2>Denasa Buildcon</h2>
                    
                    <ul class="socail_icon">
                        <li><a href="https://www.facebook.com/denasaindia/"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                        <li><a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                        <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                    </ul>
                </div>
                <div class="col-md-3 col-sm-6 footer_about quick">
                    <h2></h2>
                    <ul class="quick_link">
                        <li><a href="#"><i class="fa fa-chevron-right"></i>Building Construction</a></li>
                        <li><a href="#"><i class="fa fa-chevron-right"></i>Commercial Construction</a></li>
                        <li><a href="#"><i class="fa fa-chevron-right"></i>Project Management</a></li>
                    </ul>
                </div>
                <div class="col-md-3 col-sm-6 footer_about">
                    <h2>Current Locations</h2>
                    <a href="#" class="twitter">East India</a>
                    <a href="#" class="twitter">West India</a>
					<a href="#" class="twitter">North India</a>
					<a href="#" class="twitter">South India</a>
                </div>
                <div class="col-md-3 col-sm-6 footer_about">
                    <h2>CONTACT US</h2>
                    <address>
                        <p>Have questions, comments or just want to say hello:</p>
                        <ul class="my_address">
                            <li><a href="#"><i class="fa fa-envelope" aria-hidden="true"></i>info@denasaindia.com</a></li>
                            <li><a href="#"><i class="fa fa-phone" aria-hidden="true"></i>+91 20 27655844</a></li>
                            <li><a href="#"><i class="fa fa-map-marker" aria-hidden="true"></i><span>C – 3, Sant Tukaram Vyapar Sankul, Sector – 24, Pradhikaran, Nigdi,Pune 411044 </span></a></li>
                        </ul>
                    </address>
                </div>
            </div>
        </div>
        <div class="copyright_area">
            Copyright 2017 All rights reserved. Designed by <a href="https://colorlib.com">Colorlib.</a>
        </div>
    </footer>
    <!-- End Footer Area -->

    <!-- jQuery JS -->
    <script src="js/jquery-1.12.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Animate JS -->
    <script src="vendors/animate/wow.min.js"></script>
    <!-- Camera Slider -->
    <script src="vendors/camera-slider/jquery.easing.1.3.js"></script>
    <script src="vendors/camera-slider/camera.min.js"></script>
    <!-- Isotope JS -->
    <script src="vendors/isotope/imagesloaded.pkgd.min.js"></script>
    <script src="vendors/isotope/isotope.pkgd.min.js"></script>
    <!-- Progress JS -->
    <script src="vendors/Counter-Up/jquery.counterup.min.js"></script>
    <script src="vendors/Counter-Up/waypoints.min.js"></script>
    <!-- Owlcarousel JS -->
    <script src="vendors/owl_carousel/owl.carousel.min.js"></script>
    <!-- Stellar JS -->
    <script src="vendors/stellar/jquery.stellar.js"></script>
    <!-- Map JS -->
    <script src="https://maps.googleapis.com/maps/api/js"></script>
    <script src="vendors/map/topbuilder_map.min.js"></script>
    <!-- Theme JS -->
    <script src="js/theme.js"></script>
	
	<script>
	
	var map;
	google.maps.event.addDomListener(window, "load", function () {

    var locations_programs = [


        ['Maharashtra', 18.5204, 73.8567, 1, 'http://www.christielakekids.com/_images/map_pins/events/caldwell-community-centre.png', 'http://www.christielakekids.com'],
        ['Gujrat', 22.2587, 71.1924, 1, 'http://www.christielakekids.com/_images/map_pins/events/caldwell-community-centre.png', 'http://www.christielakekids.com'],
        ['Rajasthan', 27.0238, 74.2179, 1, 'http://www.christielakekids.com/_images/map_pins/events/dempsey-community-centre.png', 'http://www.christielakekids.com'],
        ['Karnataka', 15.3173, 75.7139, 1, 'http://www.christielakekids.com/_images/map_pins/events/brewer-arena.png', 'http://www.christielakekids.com'],
		['Tamil Nadu', 11.1271, 78.6569, 1, 'http://www.christielakekids.com/_images/map_pins/events/brewer-arena.png', 'http://www.christielakekids.com'],
		['Telangana', 18.1124, 79.0193, 1, 'http://www.christielakekids.com/_images/map_pins/events/brewer-arena.png', 'http://www.christielakekids.com'],
		['Uttar Pradesh', 26.8467, 80.9462, 1, 'http://www.christielakekids.com/_images/map_pins/events/brewer-arena.png', 'http://www.christielakekids.com'],
		['Haryana', 29.0588, 76.0856, 1, 'http://www.christielakekids.com/_images/map_pins/events/brewer-arena.png', 'http://www.christielakekids.com'],
		['Uttarakhand', 30.0668, 79.0193, 1, 'http://www.christielakekids.com/_images/map_pins/events/brewer-arena.png', 'http://www.christielakekids.com']

    ];
    
    var markersArray = [];
    var markers = {};
    var mapOptions = {

        center: new google.maps.LatLng(20.5937, 78.9629),
        zoom:5,
        scrollwheel: true,
        scaleControl: true,
        mapTypeId: google.maps.MapTypeId.ROADMAP,
        zoomControl: true,
        zoomControlOptions: {
            style: google.maps.ZoomControlStyle.LARGE,
            position: google.maps.ControlPosition.RIGHT_TOP
        },
        panControl: true,
        panControlOptions: {
            position: google.maps.ControlPosition.TOP_RIGHT
        }
    };


    var map = new google.maps.Map(document.getElementById("map_canvas"), mapOptions);

    //***  PROGRAMS

    var marker, i;
    var id = 'programs';

    for (i = 0; i < locations_programs.length; i++) {
        var id = 'programs' + i;

            marker = new google.maps.Marker({
            position: new google.maps.LatLng(locations_programs[i][1], locations_programs[i][2]),
            map: map,
            id: id,
            icon: 'http://www.christielakekids.com/_images/new/blue_circle.png',
            url: locations_programs[i][5],
            zIndex: 100
        });
	
       			

       
        /*google.maps.event.addListener(marker, 'mouseover', function (event) {
            this.setIcon('http://www.christielakekids.com/_images/map_pins/events/canoe-for-kids.png');
        });
        google.maps.event.addListener(marker, 'mouseout', function (event) {
            this.setIcon('http://www.christielakekids.com/_images/new/blue_circle.png');
        });*/



    }
});
</script>
</body>
</html>
