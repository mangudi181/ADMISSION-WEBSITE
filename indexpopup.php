<?php
 

if(isset($_POST['submit'])){
	$captcha;
		if(isset($_POST['g-recaptcha-response'])){
            $captcha=$_POST['g-recaptcha-response'];
        }
        if(!$captcha){
			echo 'captcha fail';
            
            exit;
        }
		
		
        
$name="";
$email="";
$mobile="";
$city="";
$course="";
$fathername="";


if (isset($_POST['name'])&&isset($_POST['email'])&&isset($_POST['mobile'])&&isset($_POST['city'])&&isset($_POST['course']) && isset($_POST['fathername']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$mobile=$_POST['mobile'];
$city=$_POST['city'];
$course=$_POST['course'];
$fathername=$_POST['fathername'];

//if($name!="" && $name!="0" && $email!="" && $email!="0" && $mobile!="" && $mobile!="0" && $dob!="" && $dob!="0" && $gender!="" && $gender!="0" && $country!="" && $country!="0" && $district!="" && $district!="0" && $address!="" && $address!="0" && $phy!="" && $phy!="0" && $chem!="" && $chem!="0" && $math!="" && $math!="0" && $tot!="" && $tot!="0" && $regno!="" && $regno!="0" && $school!="" && $school!="0" && $community!="" && $community!="0" && $course!="" && $course!="0")
	if($name!="" && $name!="0" && $email!="" && $email!="0" && $mobile!="" && $mobile!="0" && $course!="" && $course!="0" && $city!="" && $city!="0" && $fathername!="" && $fathername!="0")
{
$servername = 'www.mzcet.in';
$username = "mzcetin1_usermzcet";
$password = "super_user*mzcet";
$dbname = "mzcetin1_mzcet";
 $conn = mysqli_connect($servername, $username, $password, $dbname);
/* Check connection */
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "insert into directadmenquiry(`name`, `email`, `mobile`, `district`, `course`, `fathername`, `cdatetime`, `active`) values ('".$name."','".$email."','".$mobile."','".$city."','".$course."','".$fathername."',now(),'1')";
if (!mysqli_query($conn,$sql)) {
	//echo '<script language="javascript">';
//echo 'alert("Critical Error !"' .mysqli_error($con) .')';
//echo '</script>';
  echo("Error description: " . mysqli_error($conn));
}else{
	
	  // mail  start	

$to      = $email; // Send email to our user
$subject = 'MZCET | Web Enquiry'; // Give the email a subject 
$message = 'Dear '.$name.',
 
Thank you for registering with us. We will get back to you soon...

Name - '.$name.', eMail - '.$email.', Mobile - '.$mobile.' .'; // Our message above including the link
                     
$headers = 'From:donotreply@mzcet.in' . "\r\n"; // Set from headers
$headers .= 'Cc: admin@mountzion.ac.in' . "\r\n";

mail($to, $subject, $message, $headers); // Send our email


	  switch ($course) {
case "10":
$response="B.E - CIVIL ENGINEERING";
break;
case "2":
$response="B.E - COMPUTER SCIENCE AND ENGINEERING";
break;
case "9":
$response="B.E - ELECTRICAL AND ELECTRONICS ENGINEERING";
break;
case "4":
$response="B.E - ELECTRONICS AND COMMUNICATION ENGINEERING";
break;
case "6":
$response="B.E - MECHANICAL ENGINEERING";
break;
case "16":
$response="M.E - CAD / CAM";
break;
case "20":
$response="M.E - CAD / CAM - PART TIME";
break;
case "5":
$response="M.E - COMMUNICATION SYSTEMS";
break;
case "3":
$response="M.E - COMPUTER SCIENCE AND ENGINEERING";
break;
case "19":
$response="M.E - COMPUTER SCIENCE AND ENGINEERING - PART TIME";
break;
case "11":
$response="M.E - POWER ELECTRONICS AND DRIVES";
break;
case "21":
$response="M.E - POWER ELECTRONICS AND DRIVES - PART TIME";
break;
case "7":
$response="M.E - SOFTWARE ENGINEERING";
break;
case "12":
$response="M.E - STRUCTURAL ENGINEERING";
break;
case "14":
$response="M.E - STRUCTURAL ENGINEERING - PART TIME";
break;

  default:
    $response="";	
	
}
$message = 'Enquiry Details,

Name - '.$name.', eMail - '.$email.', Mobile - '.$mobile.', Course - '.$response.' .'; // Our message above including the link
$to      = 'admin@mountzion.ac.in';
mail($to, $subject, $message, $headers); // Send our email

$to      = 'muthukarthik@mountzion.ac.in';
mail($to, $subject, $message, $headers); // Send our email

$to      = 'mail2robinson@gmail.com';
mail($to, $subject, $message, $headers); // Send our email


// mail end	

	  // mail  start	
	  
/*
	  switch ($course) {
case "10":
$response="B.E - CIVIL ENGINEERING";
break;
case "2":
$response="B.E - COMPUTER SCIENCE AND ENGINEERING";
break;
case "9":
$response="B.E - ELECTRICAL AND ELECTRONICS ENGINEERING";
break;
case "4":
$response="B.E - ELECTRONICS AND COMMUNICATION ENGINEERING";
break;
case "6":
$response="B.E - MECHANICAL ENGINEERING";
break;
case "16":
$response="M.E - CAD / CAM";
break;
case "20":
$response="M.E - CAD / CAM - PART TIME";
break;
case "5":
$response="M.E - COMMUNICATION SYSTEMS";
break;
case "3":
$response="M.E - COMPUTER SCIENCE AND ENGINEERING";
break;
case "19":
$response="M.E - COMPUTER SCIENCE AND ENGINEERING - PART TIME";
break;
case "11":
$response="M.E - POWER ELECTRONICS AND DRIVES";
break;
case "21":
$response="M.E - POWER ELECTRONICS AND DRIVES - PART TIME";
break;
case "7":
$response="M.E - SOFTWARE ENGINEERING";
break;
case "12":
$response="M.E - STRUCTURAL ENGINEERING";
break;
case "14":
$response="M.E - STRUCTURAL ENGINEERING - PART TIME";
break;

  default:
    $response="";	
	
}
//$to      = 'vignesh@mountzion.ac.in'; // Send email to our user
$to      = 'admin@mountzion.ac.in'; // Send email to our user
$subject = 'MZCET | Web Enquiry'; // Give the email a subject 
$message = 'Enquiry Details,

Name - '.$name.', eMail - '.$email.', Mobile - '.$mobile.', Course - '.$response.' .'; // Our message above including the link
                     
//$headers = 'From:donotreply@mzcet.in' . "\r\n"; // Set from headers
//$headers .= 'Cc: vigneshc1593@gmail.com' . "\r\n";
//$headers .= 'Cc: hodece@mountzion.ac.in' . "\r\n";
//$headers .= 'Cc: hodmech@mountzion.ac.in' . "\r\n";
//$headers .= 'Cc: hodcse@mountzion.ac.in' . "\r\n";

$headers = 'From:donotreply@mzcet.in' . "\r\n"; // Set from headers
$headers .= 'Cc: muthukarthik@mountzion.ac.in' . "\r\n";
$headers .= 'Cc: mail2robinson@gmail.com' . "\r\n";
$headers .= 'Cc: admin@mountzion.ac.in' . "\r\n";

mail($to, $subject, $message, $headers); // Send our email

$to      = 'admin@mountzion.ac.in'; // Send email to our user
mail($to, $subject, $message, $headers); // Send our email

$to      = 'muthukarthik@mountzion.ac.in'; // Send email to our user
mail($to, $subject, $message, $headers); // Send our email

$to      = 'mail2robinson@gmail.com'; // Send email to our user
mail($to, $subject, $message, $headers); // Send our email
*/

// mail end	


echo '<script>sessionStorage.setItem("hasApplied", "true")</script>';

	echo '<script language="javascript">';
echo 'alert("Application Submitted !")';
echo '</script>';
echo '<script>setTimeout(function() {
    window.location.href = "http://www.mzcet.in/";
}, 500);</script>';
}

}else{
echo '<script language="javascript">';
echo 'alert("Enter valid value !")';
echo '</script>';
}
}else{
echo '<script language="javascript">';
echo 'alert("Enter valid values !")';
echo '</script>';
}

}
?>

<!DOCTYPE html> 
<html lang="en-US">
    
<head>
    
<title>Admission Enquiry Form | Mount Zion College of Engineering and Technology</title>
<link rel="stylesheet" href="style1.css">
 <!-- popup -->
<!--<body>
<script src="script1.js"></script>
</body>
<div class="popup">
<button id="close">&times;</button>

<a src="/popup.jpeg">
<img border="0" alt="popup" src="popup.jpeg" width="300" height="400">
<script src="script1.js"></script>
</div>-->

<!-- popup --> 




























<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="keywords" content="Engineering College Admissions, Computer Science And Engineering, Electronics And Communication Engineering, Electrical And Electronics Engineering, Mechanical Engineering, Civil Engineering, UG, PG, Engineering Degree, AICTE, NAAC, NBA, BE, ME, Anna University, Engineering Degree, Mount Zion, MZCET, Mount Zion CET, Admissions">
<meta name="description" content="For Admission Enquiry, Visit http://www.mzcet.in/Applyonline/ Contact 7373344444"> 
<meta property="og:title" content="Admission Enquiry Form  - Top Engineering college in India" />
<script src="https://www.google.com/recaptcha/api.js"></script>
<script src="js/jquery-migrate-3.0.1.min.js"></script>
<script src="js/jquery.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="css/animate.css">
<link rel="stylesheet" href="css/owl.carousel.min.css">
<link rel="stylesheet" href="css/owl.carousel.min.css">
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700,800,900&#038;display=swap" rel="stylesheet">
<link rel="icon" type="image/png" href="favicon.ico">
<link rel="shortcut icon" type="image/png" href="favicon.ico">

<style>
.lblp{padding-left: 5px !important; padding-right: 5px !important;}.modal-body{padding: 0.6rem; margin-top: 5px;text-align: left;}.row.engProg {z-index: 10;position: relative;}.engProg .new {background: #05668c;padding: 20px !important;border: 1px solid #fff !important;outline: 8px solid #05668c !important;}h3 {font-size: 35px; text-align:center;}a:hover {color:#b8f9ed !important;}.img {width: 100%;margin-bottom: -7px;}.imgs {width: 100%;padding: 15px;margin-bottom: -17px;}.bgcolor {background-color: #05668c;}.site-footer {margin-top: -15px;}.imgf {background: #fff;}.img-align {border: 2px solid #05668c;padding: 28px;padding-top: 23px;		border-radius: 50px;height: 100px;width: 99px;inline-size: 100px;margin-top: 8px;}.Fac_Title {font-size: 16px;color: #05668c;padding-top: 13px;margin-left: 1px;}.Fac_Title_lib {font-size: 16px;color: #09c;margin-top: -11px;margin-left: 1px;}.Fac_Title_infa {	font-size: 16px;color: #09c;padding-top: 13px;margin-left: -17px;white-space: nowrap;}.list-unstyled {justify-content: center;display: flex;}.grid:hover{background-color:#4E9CA9}@media (max-width: 320px){.ftco-counter .text strong.number {font-size: 35px;}}.bg_Color{background-color :#05668c !important ;}@media (max-width: 768px){.mtb{margin-top: -15px;margin-bottom: -11px;margin-left: 50px;}}@media (max-width: 320px){.mtb{margin-top: -40px;}}.title_1 {background-color: #4E9CA9;color: #fff;
 padding: 9px 9px 9px 9px;}.modal-title{color: #fff;}.close{color: #fff; opacity: unset;}.modal{top: 43px;}@media (max-width: 425px){.modal-header h2{font-size: 1.5rem;}.modal-body{padding: 0.5rem;}.form-group {margin-bottom: 0.5rem;}.modal{top: 60px;}}@media (max-width: 425px){.ftco-navbar-light .navbar-nav {padding-bottom: 10px;margin-right:0px;padding-right: 186px;}} body{font-family: 'Montserrat', sans-serif;font-family: 'Montserrat', sans-serif;}.font_clr{color:#ffffff !important;}.vidwithxheght{width:100%;}
</style>

<script async src="https://www.googletagmanager.com/gtag/js?id=UA-59498362-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-59498362-1');
  gtag('config', 'AW-801669436');  
</script>

<script>
   
   
function gtag_report_conversion(url) {
  var callback = function () {
    if (typeof(url) != 'undefined') {
      window.location = url;
    }
  };
  gtag('event', 'conversion', {
      'send_to': 'AW-801669436/PnohCJje9dUBELyCov4C',
      'event_callback': callback
  });
  return false;
}

</script>
   
 <script>
jQuery( document ).ready(function($){
	$('myform').on('submit', function(){
		gtag_report_conversion('http://www.mzcet.in/Applyonline/index.php');
	});
});
</script>



<!--START Placement scrolling-->

<script>
var slideIndex = 1;
showDivs(slideIndex);

function plusDivs(n) {
  showDivs(slideIndex += n);
}

function showDivs(n) {
  var i;
  var x = document.getElementsByClassName("mySlides");
  if (n > x.length) {slideIndex = 1}    
  if (n < 1) {slideIndex = x.length}
  for (i = 0; i < x.length; i++) {
     x[i].style.display = "none";  
  }
  x[slideIndex-1].style.display = "block";  
}
</script>
<script type="text/javascript">
(function($) {
	$(function() {
		$("#scroller").simplyScroll();
	});
})(jQuery);

</script>
<link href="../slider-stuff/thumbs2.css" rel="stylesheet" />
<link href="../slider-stuff/thumbnail-slider.css" rel="stylesheet" type="text/css" />
<script src="../slider-stuff/thumbnail-slider.js" type="text/javascript"></script>


<!--END  Placement scrolling-->
<!-- popup -->
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<!-- popup -->

</head>



	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">

			
<article id="post-6374" class="post-6374 page type-page status-publish hentry">

	<div class="entry-head">
			</div>

	<div class="content-wrap">
		<div class="content-wrap-inner">

			<div class="entry-content">
			
   
    
    

<header class="header_area">
<div class="main_menu">
<div class="container-fulid bgcolor">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark ftco-navbar-light" id="ftco-navbar"> <a class="navbar-brand logo_h" target="_blank" href="https://mzcet.in/"> <img src="images/Awesome-Cycles-Logo2.png" class="imgs" alt="logo MZCET" width="500" /> </a>
<div class="container d-flex align-items-center mtb">
<ul class="navbar-nav mr-auto">      </ul>
<ul class="navbar-nav navbar-right">
<li class="nav-item"><a href="../default.php" target="_blank" class="nav-link">Home</a></li>
</ul></div>
</nav></div>
</div>






<div id="slidershow">
<section class="ftco-section ftco-no-pt ftco-no-pb ftco-counter img" id="section-counter" data-stellar-background-ratio="0.5" style="overflow: hidden;">
<div class="container p2rem">
<div class="row">
<div class="col-md-4" style="background-color: #05668c;">
<h1 class="mb-2 mt-2 ml21p">Admission Open 2026</h1>
<form id="myform" action="index.php" class="form-horizontal" method="post" name="Admissionmenu">
            <input id="Admissionmenu" name="Admissionmenu" type="hidden" value="Admissionmenu" />
<div class="mt-3 row">
<div class="col-sm-12 col-md-12 col-lg-12">
                <input id="name" class="form-control" name="name" type="text" placeholder="Enter Name *" required pattern="^[a-zA-Z]+\s?[a-zA-Z]+$" title="Name is required, dot not allowed" />
              </div>
</div>
<div class="mt-3 row">
<div class="col-sm-12 col-md-12 col-lg-12">
                <input id="fathername" class="form-control" name="fathername" type="text" placeholder="Enter Father's Name *" required pattern="^[a-zA-Z]+\s?[a-zA-Z]+$" title="Father Name is required, dot not allowed" />
              </div>
</div>
<div class="mt-3 row">
<div class="col-sm-12 col-md-12 col-lg-12">
                <select id="course" class="form-control" name="course" required=""><option selected="selected" value="">Select Course *</option>
				<option class="option" value="10">B.E - CIVIL ENGINEERING</option>
<option class="option" value="2">B.E - COMPUTER SCIENCE AND ENGINEERING</option>
<option class="option" value="9">B.E - ELECTRICAL AND ELECTRONICS ENGINEERING</option>
<option class="option" value="4">B.E - ELECTRONICS AND COMMUNICATION ENGINEERING</option>
<option class="option" value="6">B.E - MECHANICAL ENGINEERING</option>
<!--<option class="option" value="16">M.E - CAD / CAM</option>-->
<!--<option class="option" value="20">M.E - CAD / CAM - PART TIME</option>-->

<!--<option class="option" value="19">M.E - COMPUTER SCIENCE AND ENGINEERING - PART TIME</option>-->
<!--<option class="option" value="11">M.E - POWER ELECTRONICS AND DRIVES</option> -->
<option class="option" value="11">B.TECH - ARTIFICIAL INTELLIGENCE AND DATA SCIENCE</option>
<!--<option class="option" value="21">M.E - POWER ELECTRONICS AND DRIVES - PART TIME</option>-->
<!--<option class="option" value="7">M.E - SOFTWARE ENGINEERING</option>-->
<!--<option class="option" value="12">M.E - STRUCTURAL ENGINEERING</option>
<option class="option" value="14">M.E - STRUCTURAL ENGINEERING - PART TIME</option> -->
<option class="option" value="12">B.TECH - INFORMATION AND TECHNOLOGY
</option>
<option class="option" value="5">M.E - COMMUNICATION SYSTEMS</option>
<option class="option" value="3">M.E - COMPUTER SCIENCE AND ENGINEERING</option>
<option class="option" value="14">MBA - MASTER OF BUSINESS ADMINISTRATION</option>
				</select>
              </div>
</div>
<div class="mt-3 row">
<div class="col-sm-12 col-md-12 col-lg-12">
                <input id="email" class="form-control" name="email" type="email" placeholder="Enter Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Enter valid email id" required="" />
              </div>
</div>
<div class="mt-3 row">
<div class="col-sm-12 col-md-12 col-lg-12">
                <input id="city" class="form-control" name="city" type="text" placeholder="Enter Your Location *" required pattern="^[a-zA-Z]+\s?[a-zA-Z]+$" title="Place is required, dot not allowed" />
              </div>
</div>
<div class="mt-3 row">
<div class="col-sm-12 col-md-12 col-lg-12">
                <input id="mobile" class="form-control" name="mobile" type="text" pattern="[0-9]{10}" title="Enter valid mobile no." placeholder="Mobile Number *" required />
              </div>
</div>
<div class="mt-2 row">
<div class="col-sm-12 col-md-12 col-lg-12">
            <input type="checkbox" name="Agree" value="1" id="Agree" checked="checked" disabled class="widget_input">
            <span style="color:yellow">I agree to receive the admission related messages.</span>
           </div>
</div>
<div class="mt-2 row">
<div class="col-sm-12 col-md-12 col-lg-12">
<div class="form-row" style="text-align: -webkit-center;">
<span class="msg-error error" style="
    color: white;"></span><br />
<div id="recaptcha" class="g-recaptcha" data-sitekey="6LdzK6oZAAAAACV_ck85Q42IUxBFAJzJ-jKPXoaY"></div>
</div>
</div></div>
<div class="mt-2 row">
<div class="col-sm-8 col-md-8 col-lg-8 mt-2">
                <button id="submit" value="submit" class="btn btn-primary col-sm-6" name="submit" type="submit"><b><span style="color:yellow">Submit</span></b></button>				
              </div>
</div>
<div class="mt-2 row">
<div class="col-sm-8 col-md-8 col-lg-8 mt-2">
              <label class="col-sm-10 col-md-10 col-lg-10 control-label" for="conact"> <span style="color:yellow">Contact:</span> <i class="fa fa-phone"></i> <a style="color: yellow;" href="tel:7373344444">7373344444<br>9659173000</a></label>
</div></div>

</form>
</div>
<div class="col-md-8">
<div class="slider-item"> <img src="images/mzcettop.webp" alt="Engineering Admission" class="img"> </div>
</div>
</div>
<br><br>

<a href="#page" class="scrollup" id="btn-scrollup"><i class="fa fa-angle-up"></i></a></body>


</html>