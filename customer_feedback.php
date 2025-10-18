<?php
    session_start();
    
    include('connection.php');

    $Customer_ID = $date = $message = "";

    if (isset($_POST['submit'])) {
        if (isset($_SESSION['Customer_ID'])) {
            $Customer_ID = $_SESSION['Customer_ID'];
            $date = date('Y-m-d'); // Use 'Y' for the full year format
            $message = $_POST['message'];
            $sql = "INSERT INTO feedback(date, message, Customer_ID) VALUES('$date', '$message', '$Customer_ID')";
            if (mysqli_query($conn, $sql)) {
                header("Location: customer_feedback.php");
            } else {
                echo "Error: " . $sql . "<br>" . mysqli_error($conn);
            }
        } else {
            echo "User ID is not set in the session.";
            
        }
}
?>

<!DOCTYPE HTML>
<html>
	<head>
	<title>Footwear
	</title>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Facebook and Twitter integration -->
	<meta property="og:title" content=""/>
	<meta property="og:image" content=""/>
	<meta property="og:url" content=""/>
	<meta property="og:site_name" content=""/>
	<meta property="og:description" content=""/>
	<meta name="twitter:title" content="" />
	<meta name="twitter:image" content="" />
	<meta name="twitter:url" content="" />
	<meta name="twitter:card" content="" />

	<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Rokkitt:100,300,400,700" rel="stylesheet">
	
	<!-- Animate.css -->
	<link rel="stylesheet" href="MainStyle/css/animate.css">
	<!-- Icomoon Icon Fonts-->
	<link rel="stylesheet" href="MainStyle/css/icomoon.css">
	<!-- Ion Icon Fonts-->
	<link rel="stylesheet" href="MainStyle/css/ionicons.min.css">
	<!-- Bootstrap  -->
	<link rel="stylesheet" href="MainStyle/css/bootstrap.min.css">

	<!-- Magnific Popup -->
	<link rel="stylesheet" href="MainStyle/css/magnific-popup.css">

	<!-- Flexslider  -->
	<link rel="stylesheet" href="MainStyle/css/flexslider.css">

	<!-- Owl Carousel -->
	<link rel="stylesheet" href="MainStyle/css/owl.carousel.min.css">
	<link rel="stylesheet" href="MainStyle/css/owl.theme.default.min.css">
	
	<!-- Date Picker -->
	<link rel="stylesheet" href="MainStyle/css/bootstrap-datepicker.css">
	<!-- Flaticons  -->
	<link rel="stylesheet" href="MainStyle/fonts/flaticon/font/flaticon.css">

	<!-- Theme style  -->
	<link rel="stylesheet" href="MainStyle/css/style.css">

    <link rel="stylesheet" href="customerRegistrationstyle/css/style.css">
    <link rel="stylesheet" href="customerRegistrationstyle/fonts/material-design-iconic-font/MainStyle/css/material-design-iconic-font.min.css">

	</head>
	<body>
		
	<div class="colorlib-loader"></div>

	<div id="page">
	<?php include('headers/Main_Header.php');?>

		<div class="breadcrumbs">
			<div class="container">
				<div class="row">
					<div class="col">
						<p class="bread"><span><a href="index.html">Home</a></span> / <span>Registration</span></p>
					</div>
				</div>
			</div>
		</div>
<div class="container">
        <div class="row">
					<div class="col-md-12">
						<div class="contact-wrap">
							<h3>Feedback</h3>
							<form action="<?php echo $_SERVER["PHP_SELF"]?>"method="POST" class="contact-form">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group">
										
											<textarea id="fname" name="message" class="form-control" placeholder="write your feedback here.." style="height:125px";></textarea>
										</div>
										<div class="form-group">
										<button class="form-control" name="submit" style="background-color: blue; ">submit</button>

										</div>
									</div>
                                </div>
                            </form>
                        </div>
                    </div>
        </div>
		
        </div>
		
		<?php include("headers/Footer.php");?>
	</div>

	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="ion-ios-arrow-up"></i></a>
	</div>
	
	<!-- jQuery -->
	<script src="MainStyle/js/jquery.min.js"></script>
   <!-- popper -->
   <script src="MainStyle/js/popper.min.js"></script>
   <!-- bootstrap 4.1 -->
   <script src="MainStyle/js/bootstrap.min.js"></script>
   <!-- jQuery easing -->
   <script src="MainStyle/js/jquery.easing.1.3.js"></script>
	<!-- Waypoints -->
	<script src="MainStyle/js/jquery.waypoints.min.js"></script>
	<!-- Flexslider -->
	<script src="MainStyle/js/jquery.flexslider-min.js"></script>
	<!-- Owl carousel -->
	<script src="MainStyle/js/owl.carousel.min.js"></script>
	<!-- Magnific Popup -->
	<script src="MainStyle/js/jquery.magnific-popup.min.js"></script>
	<script src="MainStyle/js/magnific-popup-options.js"></script>
	<!-- Date Picker -->
	<script src="MainStyle/js/bootstrap-datepicker.js"></script>
	<!-- Stellar Parallax -->
	<script src="MainStyle/js/jquery.stellar.min.js"></script>
	<!-- Google Map -->
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCefOgb1ZWqYtj7raVSmN4PL2WkTrc-KyA&sensor=false"></script>
	<script src="MainStyle/js/google_map.js"></script>
	<!-- Main -->
	<script src="MainStyle/js/main.js"></script>
    <script src="MainStyle/js/Validations.js"></script>
	</body>
</html>


