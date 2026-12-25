<?php  

include 'header.php';  

if(isset($_REQUEST['submit']))
	{  
		$email=$_REQUEST['email'];
		$password=$_REQUEST['password'];
		
	    $sql="SELECT * FROM user WHERE email='".$email."' and password='".$password."' ";
	    $retval=mysqli_query($conn, $sql); 

		if(mysqli_num_rows($retval)>0)
		{
			$row = mysqli_fetch_assoc($retval);
			 
			
			$_SESSION["id"]=$row['id'];
			$_SESSION["first_name"]=$row['first_name'];
			$_SESSION["last_name"]=$row['last_name'];
			$_SESSION["mobile_no"]=$row['mobile_no'];
			$_SESSION["email"]=$row['email'];
			$_SESSION["user_type"]=$row['user_type'];
			$_SESSION["profile_image"]=$row['profile_image'];

			
			
			
			echo "<script>window.location.href = 'http://localhost/basket/admin'</script>"; 
			
		}
	}
?>



<div class="" id="myModal1" tabindex="-1" role="dialog">
		<div class="modal-dialog">
			<!-- Modal content-->
			<div class="modal-content">
				<div class="modal-body modal-body-sub_agile">
					<div class="main-mailposi">
						<span class="fa fa-envelope-o" aria-hidden="true"></span>
					</div>
					<div class="modal_body_left modal_body_left1">
						<h3 class="agileinfo_sign">Sign In </h3>
						<p>
							Sign In now, Let's start your Grocery Shopping. Don't have an account?
							<a href="#" data-toggle="modal" data-target="#myModal2">
								Sign Up Now</a>
						</p>
						<form action="login.php" method="post">
							<div class="styled-input agile-styled-input-top">
								<input type="text" placeholder="email" name="email" required="">
							</div>
							<div class="styled-input">
								<input type="password" placeholder="password" name="password" required="">
							</div>
							<input type="submit" name="submit" value="Sign In">
						</form>
						<div class="clearfix"></div>
					</div>
					<div class="clearfix"></div>
				</div>
			</div>
			<!-- //Modal content-->
		</div>
	</div>

<?php  include 'footer.php';  ?>



	<!-- password-script -->
	<script>
		window.onload = function () {
			document.getElementById("password1").onchange = validatePassword;
			document.getElementById("password2").onchange = validatePassword;
		}

		function validatePassword() {
			var pass2 = document.getElementById("password2").value;
			var pass1 = document.getElementById("password1").value;
			if (pass1 != pass2)
				document.getElementById("password2").setCustomValidity("Passwords Don't Match");
			else
				document.getElementById("password2").setCustomValidity('');
			//empty string means no validation error
		}
	</script>
	<!-- //password-script -->

