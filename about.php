<?php
session_start();
error_reporting(0);

include('includes/dbconnection.php');
?>
<!DOCTYPE html>
<html>
<head>
<title>Online DJ Management System || About Us</title>
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<!-- Custom Theme files -->
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" href="css/touchTouch.css" type="text/css" media="all" />
<!-- Custom Theme files -->
<script src="js/jquery.min.js"></script>
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!--webfont-->
<link href='http://fonts.googleapis.com/css?family=Monoton' rel='stylesheet' type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Raleway' rel='stylesheet' type='text/css'>
<!---//End-css-style-switecher----->
<script type="text/javascript" src="js/jquery.fancybox.js"></script>
		<link rel="stylesheet" type="text/css" href="css/jquery.fancybox.css" media="screen" />
	   <script type="text/javascript">
			$(document).ready(function() {
				/*
				 *  Simple image gallery. Uses default settings
				 */

				$('.fancybox').fancybox();

			});
		</script>

</head>
<body>
<!---->
<?php include_once('includes/header.php');?>
<div class="about content">
	 <div class="container"> 		 
		 <ol class="breadcrumb">
		  <li><a href="index.php">Home</a></li>
		  <li class="active">About</li>	  
		 </ol>
		 <?php
$sql="SELECT * from tblpage where PageType='aboutus'";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
		 <h2><?php  echo htmlentities($row->PageTitle);?></h2>
		 <div class="about-main">
			 <div class="col-md-6 abt-pic">
				 <img src="images/about.jpg" class="img-responsive" alt=""/>
			 </div>
			 <div class="col-md-6 abt-pic-info">
				 
				 <p style="color:#fff"><?php  echo $row->PageDescription;?>.</p>
				
			 </div>
			 <?php $cnt=$cnt+1;}} ?>
			 <div class="clearfix"></div>
		 </div>
	
		 <div class="latest">
			 <h3>LaTeSt PhOtOs FrOm OuR EvEnTs</h3>		
			 <div class="pic start">
				 <a class="fancybox" href="images/latest1.jpg" data-fancybox-group="gallery" title="Lorem ipsum dolor sit amet"><img src="images/latest1.jpg" class="img-style row6" alt=""><span> </span></a>	
				 <h4><a href="event.html">Electro Vibes</a></h4>
				 <p>DJ spinning electrifying beats at a packed nightclub event with glowing visuals..</p>
			 </div>
			 <div class="pic">
				 <a class="fancybox" href="images/latest2.jpg" data-fancybox-group="gallery" title="Lorem ipsum dolor sit amet"><img src="images/latest2.jpg" class="img-style row6" alt=""><span> </span></a>	
				 <h4><a href="event.html">Live Set Experience
				 </a></h4>
				 <p>SDynamic duo of DJs performing live with synchronized lighting and sound effects.</p>
			 </div>
			 <div class="pic">
				 <a class="fancybox" href="images/latest3.jpg" data-fancybox-group="gallery" title="Lorem ipsum dolor sit amet"><img src="images/latest3.jpg" class="img-style row6" alt=""><span> </span></a>	
				 <h4><a href="event.html">Festival Fever
				 </a></h4>
				 <p>Crowd goes wild during a high-energy set at an outdoor music festival..</p>
			 </div>
			 <div class="pic">
				 <a class="fancybox" href="images/latest4.jpg" data-fancybox-group="gallery" title="Lorem ipsum dolor sit amet"><img src="images/latest4.jpg" class="img-style row6" alt=""><span> </span></a>	
				 <h4><a href="event.html">Nightclub Beat</a></h4>
				 <p>Solo DJ performing live in an upscale club with a stunning light show.</p>
			 </div>
			 <div class="pic">
				 <a class="fancybox" href="images/latest5.jpg" data-fancybox-group="gallery" title="Lorem ipsum dolor sit amet"><img src="images/latest5.jpg" class="img-style row6" alt=""><span> </span></a>	
				 <h4><a href="event.html">EDM Madness</a></h4>
				 <p>Massive crowd enjoying a spectacular EDM performance with lasers and visuals.</p>
			 </div>
			 <div class="clearfix"></div>
		 </div>
		<?php include_once('includes/footer.php');?>
	 </div>
</div>
<!---->

<!---->
</body>
</html>