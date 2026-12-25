<?php 
	session_start();
	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'neha';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);
	
	
	 $sql="SELECT * FROM website_setting WHERE id=1";
	 $retval=mysqli_query($conn, $sql);  
	
		if(mysqli_num_rows($retval)>0)
		{
			$web_obj = mysqli_fetch_object($retval); 
		}
?>

<!--
Author: W3layouts
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE html>
<html lang="zxx">

<head>
	<title><?php echo strip_tags($web_obj->website_name); ?></title>
    <link rel="icon" type="image/x-icon" href="admin/<?php echo $web_obj->website_icon; ?>">
	<!--/tags -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="Big Shop Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<!--//tags -->
	<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
	<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
	<link href="css/font-awesome.css" rel="stylesheet">
	<!--pop-up-box-->
	<link href="css/popuo-box.css" rel="stylesheet" type="text/css" media="all" />
	<!--//pop-up-box-->
	<!-- price range -->
	<link rel="stylesheet" type="text/css" href="css/jquery-ui1.css">
	<!-- flexslider -->
	<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" />
	<!-- fonts -->
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800" rel="stylesheet">
</head>

<body>
	<!-- top-header -->
	<div class="header-most-top">
		<p>Electronics Offer Zone</p>
	</div>
	<!-- //top-header -->
	<!-- header-bot-->
	<div class="header-bot">
		<div class="header-bot_inner_wthreeinfo_header_mid">
			<!-- header-bot-->
			<div class="col-md-4 logo_agile">
				<h1>
					<a href="index.php">
						<!--<span>B</span>ig
						<span>S</span>hop-->
                        <?php echo $web_obj->website_name; ?>
						<img src="admin/<?php echo $web_obj->website_logo; ?>" height="50" width="100" alt=" ">
					</a>
				</h1>
			</div>
			<!-- header-bot -->
			<div class="col-md-8 header">
				<!-- header lists -->
				<ul>
					<li>
						<a class="play-icon popup-with-zoom-anim" href="#">
							<span class="fa fa-map-marker" aria-hidden="true"></span><?php echo $web_obj->address_1; ?></a>
					</li>
					<li>
						<a href="#" data-toggle="modal" >
							<span class="fa fa-envelope-o" aria-hidden="true"></span><?php echo $web_obj->email_1; ?></a>
					</li>
					<li>
						<span class="fa fa-phone" aria-hidden="true"></span><?php echo $web_obj->phone_1; ?>
					</li>
					<li>
						<a href="login.php">
							<span class="fa fa-unlock-alt" aria-hidden="true"></span> Sign In 
                        </a>
					</li>
                    <li>
						<a href="register.php" >
							<span class="fa fa-pencil-square-o" aria-hidden="true"></span> Sign Up </a>
					</li>
				</ul>
				
				<div class="clearfix"></div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>
	
	
        
        
	<!-- navigation -->
	<div class="ban-top">
		<div class="container">
			<div class="agileits-navi_search">
				<!--<form action="#" method="post">
					<select id="agileinfo-nav_search" name="agileinfo_search" required="">
						<option value="">All Categories</option>
                       <?php $sql="SELECT * FROM category  order by id DESC";
						 	 $retval=mysqli_query($conn, $sql);  
							 while($obj = mysqli_fetch_object($retval)){ 
							?>
						<option onChange="" onClick="calcall()"  value="<?php echo $obj->id; ?>"> <?php echo $obj->name; ?></option>
                        <?php } ?>
					</select>
				</form>-->
			</div>
			<div class="top_nav_left">
				<nav class="navbar navbar-default">
					<div class="container-fluid">
						<!-- Brand and toggle get grouped for better mobile display -->
						<div class="navbar-header">
							<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1"
							    aria-expanded="false">
								<span class="sr-only">Toggle navigation</span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
						</div>
						<!-- Collect the nav links, forms, and other content for toggling -->
						<div class="collapse navbar-collapse menu--shylock" id="bs-example-navbar-collapse-1">
							<ul class="nav navbar-nav menu__list">
								<li class="active">
									<a class="nav-stylehead" href="index.php">Home
										<span class="sr-only">(current)</span>
									</a>
								</li>
								<li>
									<a class="nav-stylehead" href="about.php">About us
									</a>
								</li>
								<li>
									<a class="nav-stylehead" href="contact.php">Contact us
									</a>
								</li>
								<li>
									<a class="nav-stylehead" href="help.php">Help
									</a>
								</li>
								<li>
									<a class="nav-stylehead" href="terms.php">Terms of use
									</a>
								</li>
								<li>
									<a class="nav-stylehead" href="privacy.php">Privacy Policy
									</a>
								</li>
                                <li class="">
									<a class="nav-stylehead" href="product.php">All Items</a>
								</li>
                                <?php $sql="SELECT * FROM category  order by id DESC";
						 	 $retval=mysqli_query($conn, $sql);  
							 while($obj = mysqli_fetch_object($retval)){  ?>
							 	<li class="">
									<a class="nav-stylehead" href="product.php?cat_id=<?php echo $obj->id; ?>&cat_name=<?php echo $obj->name; ?>"></a>
								</li>
							 <?php } ?>
												
							</ul>
						</div>
					</div>
				</nav>
			</div>
		</div>
	</div>
	<!-- //navigation -->
    
  