<?php  include 'header.php';  ?>


	<!-- banner-2 -->
	<div class="page-head_agile_info_w3l">

	</div>
	<!-- //banner-2 -->
	<!-- page -->
	<div class="services-breadcrumb">
		<div class="agile_inner_breadcrumb">
			<div class="container">
				<ul class="w3_short">
					<li>
						<a href="index.html">Home</a>
						<i>|</i>
					</li>
					<li>contact Us</li>
				</ul>
			</div>
		</div>
	</div>
	<!-- //page -->
    
  <?php
    
    if(isset($_POST['submit']))
    {
		
	
		$id=$_POST['id'];
		$name=$_POST['name'];
		$subject=$_POST['subject'];
		$email=$_POST['email'];
		$message=$_POST['message'];
		$mobile_no=$_POST['mobile_no'];
		$status="active";
		$date_time=date('d-m-Y h:i:s');
		
		
		
	
			$sql = 'INSERT INTO	enquiry(name,subject,email,password,message,mobile_no,status,date_time) VALUES ("'.$name.'","'.$subject.'","'.$email.'","'.$password.'","'.$message.'","'.$mobile_no.'","'.$status.'","'.$date_time.'")';
			
			
			if(mysqli_query($conn,$sql))
			{  
				echo "<script>alert('Enquiry submitted successfully ! we will contect you 24 hour')</script>"; 
				echo "<script>window.location.href = 'http://localhost/basket/contact.php'</script>"; 
			}
			else
			{  
				echo "<script>alert('Could not insert record: mysqli_error($conn)')</script>";
				echo "<script>window.location.href = 'http://localhost/basket/contact.php'</script>"; 
			}
		
		
    
    }
	
?>
    
    
	<!-- contact page -->
	<div class="contact-w3l">
		<div class="container">
			<!-- tittle heading -->
			<h3 class="tittle-w3l">Contact Us
				<span class="heading-style">
					<i></i>
					<i></i>
					<i></i>
				</span>
			</h3>
			<!-- //tittle heading -->
			<!-- contact -->
			<div class="contact agileits">
				<div class="contact-agileinfo">
					<div class="contact-form wthree">
						<form action="contact.php" method="post">
                         <input type="hidden" name="id" value="id" id="id" />
							<div class="">
								<input type="text" name="name" placeholder="Name" required="">
							</div>
							<div class="">
								<input class="text" type="text" name="subject" placeholder="Subject" required>
							</div>
							<div class="">
								<input class="email" type="email" name="email" placeholder="Email" required>
							</div>
                             <div class="">
								<input type="text" name="mobile_no" placeholder="Mobile No." required>
							</div>
							<div class="">
								<textarea placeholder="Message" name="message" required></textarea>
							</div>
							<input type="submit" name="submit" value="Submit">
						</form>
					</div>
					<div class="contact-right wthree">
						<div class="col-xs-7 contact-text w3-agileits">
							<h4>GET IN TOUCH :</h4>
							<p>
								<i class="fa fa-map-marker"></i><?php echo $web_obj->address_1; ?>.</p>
                            <p>
								<i class="fa fa-map-marker"></i><?php echo $web_obj->address_2; ?>.</p>
							<p>
								<i class="fa fa-phone"></i><?php echo $web_obj->phone_1; ?></p>
							<p>
								<i class="fa fa-phone"></i><?php echo $web_obj->phone_2; ?></p>
							<p>
								<i class="fa fa-envelope-o"></i> Email :
								<a href="mailto:<?php echo $web_obj->email_1; ?>"><?php echo $web_obj->email_1; ?></a>
							</p>
                            <p>
								<i class="fa fa-envelope-o"></i> Email :
								<a href="mailto:<?php echo $web_obj->email_2; ?>"><?php echo $web_obj->email_2; ?></a>
							</p>
						</div>
						<div class="col-xs-5 contact-agile">
							<img src="images/contact2.jpg" alt="">
						</div>
						<div class="clearfix"> </div>
					</div>
				</div>
			</div>
			<!-- //contact -->
		</div>
	</div>
	<!-- map -->
	<div class="map w3layouts">
		<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d55565170.29301636!2d-132.08532758867793!3d31.786060306224!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x54eab584e432360b%3A0x1c3bb99243deb742!2sUnited+States!5e0!3m2!1sen!2sin!4v1512365940398"
		    allowfullscreen></iframe>
	</div>
	<!-- //map -->
    
<?php  include 'footer.php';  ?>
	