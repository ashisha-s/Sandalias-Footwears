<?php 
include("connection.php");
session_start();

if (isset($_POST["login"])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Protect against SQL injection
    $email = mysqli_real_escape_string($conn, $email);
    $password = mysqli_real_escape_string($conn, $password);

    // Verify the connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "SELECT * FROM login WHERE Email='$email' AND Password='$password'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $row = mysqli_fetch_array($result);
        if ($row) {
            if ($row["Usertype"] == "admin") {
                $_SESSION['username'] = $email;
                $_SESSION['name'] = 'Admin';
                echo '<script>window.location.href="Admin_Home.php";</script>';
                exit();
            } elseif ($row["Usertype"] == "customer") {
                $_SESSION['username'] = $email;
                $sql = "SELECT * FROM customer WHERE Email='$email'";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    $row = mysqli_fetch_array($result);
                    $_SESSION['CustomerName'] = $row["Name"];
                    $_SESSION['Customer_ID']=$row['Customer_ID'];
                }
                echo '<script>window.location.href="customer_home.php";</script>';
                exit();
            } else {
                $_SESSION['loginMessage'] = "Invalid username or password";
                echo '<script>alert("Invalid username or password"); window.location.href="login.php";</script>';
                exit();
            }
        } else {
            $_SESSION['loginMessage'] = "Invalid username or password";
            echo '<script>alert("Invalid username or password"); window.location.href="login.php";</script>';
            exit();
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE HTML>
<html>
<head>
    <title>Footwear</title>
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
                    <p class="bread"><span><a href="index.html">Home</a></span> / <span>Login</span></p>
                </div>
            </div>
        </div>
    </div>


    <div id="colorlib-contact">
    
    <div class="wrapper">
        <div class="inner">
            <form action="<?php echo $_SERVER["PHP_SELF"]?>" method="POST" class="sign-in-form">
                <h3>Login Here..</h3>
                <div class="form-wrapper">
                    <label for="">Email</label>
                    <input type="text" name="email" class="form-control" id="email" required>
                </div>
                <div class="form-wrapper">
                    <label for="">Password</label>
                    <input type="password" name="password" class="form-control" id="password" required>
                </div>
                <input class="button" type="submit" value="Login" name="login"><br><br>
                <center><p class="message">Not registered? <a href="customer_registration.php"><u class="link">Create an account</u></a></p></center>
            </form>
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
</body>
</html>
