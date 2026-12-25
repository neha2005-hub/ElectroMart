<?php  include 'header.php'; 

	if(isset($_POST['submit']))
    {
		$first_name=$_POST['first_name'];
		$last_name=$_POST['last_name'];
		$mobile_no=$_POST['mobile_no'];
		$email=$_POST['email'];
		$password=$_POST['password'];
		$user_type=$_POST['user_type'];
		
		$sql='SELECT * FROM user WHERE email= "'.$email.'" order by id DESC';
		$retval=mysqli_query($conn,$sql);
		if(mysqli_num_rows($retval)>0)
		{
			echo "<script>alert('Email Already Exist.')</script>"; 
			echo "<script>window.location.href = 'http://localhost/basket/register.php'</script>"; 
		}
		else{
			$sql = 'INSERT INTO	user(first_name,last_name,mobile_no,email,password,user_type) VALUES ("'.$first_name.'","'.$last_name.'","'.$mobile_no.'","'.$email.'","'.$password.'","'.$user_type.'")';
			
			if(mysqli_query($conn,$sql))
			{  
				echo "<script>alert('Saved successfully')</script>"; 
				echo "<script>window.location.href = 'http://localhost/basket/login.php'</script>"; 
			}
			else
			{  
				echo "<script>alert('Could not insert record: mysqli_error($conn)')</script>";
				echo "<script>window.location.href = 'http://localhost/basket/register.php'</script>"; 
			}
		}
    }
    
?>
     

	
	<div class="" id="myModal2" tabindex="-1" role="dialog">
		<div class="modal-dialog">
			<!-- Modal content-->
			<div class="modal-content">
				<div class="modal-body modal-body-sub_agile">
					<div class="main-mailposi">
						<span class="fa fa-envelope-o" aria-hidden="true"></span>
					</div>
					<div class="modal_body_left modal_body_left1">
						<h3 class="agileinfo_sign">Sign Up</h3>
						<p>
							Come join the Big Shop! Let's set up your Account.
						</p>
						<form action="register.php" method="post" id="frm">
							<div class="styled-input agile-styled-input-top">
								<input type="text" placeholder="first_name" name="first_name" id="first_name" required="">
							</div>
                            <div class="styled-input">
								<input type="text" placeholder="last_name" name="last_name" id="last_name" required="">
							</div>
							<div class="styled-input">
								<input type="text" placeholder="mobile_no" name="mobile_no" id="mobile_no" required="">
							</div>
                            <div class="styled-input">
								<input type="email" placeholder="email" name="email" id="email" required="">
							</div>
                            <div class="styled-input">
								<select  name="user_type" id="user_type" required="">
                                	<option value="">===Select User Type===</option>
                                    <option value="customer">Customer</option>
                                    <option value="seller">Seller</option>
                                </select>
							</div>
                            <div class="styled-input">
								<input type="password" placeholder="password" name="password" id="password" required="">
							</div>
							<!-- <input type="submit" name="submit"  value="Sign Up"> -->
						</form>
                         <button id="submit">Serialize form values</button>  
						<div class="cls1"></div> 
						<p>
							<a href="#" class="msg"></a>
						</p>
					</div>
				</div>
			</div>
			<!-- //Modal content-->
		</div>
	</div>

<?php  include 'footer.php';  ?>


	<!-- password-script -->
	<script src="https://code.jquery.com/jquery-1.10.2.js"></script>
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
		
		
		$(document).ready(function()
		{
			$("#submit").click(function()
			{
				
				var formval= $("#frm").serialize();
				
				jQuery.ajax({  
				url: 'signup_ajex.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'first_name' : $("#first_name").val(),
						'last_name': $("#last_name").val(),
						'mobile_no': $("#mobile_no").val(),
						'email': $("#email").val(),
						'user_type': $("#user_type").val(),
						'password': $("#password").val(),
					  },
				success: function(res) {
					$('#frm')[0].reset();
					if(res.status=='200'){
							$('.msg').text(res.message);
					}else{
						$('.msg').text(res.message+' Someting went wrong please Try again');
					}
					alert(res.status+' \n '+res.message);
				  }  
			}); 
		});	
	}); 
</script>
	<!-- //password-script -->

