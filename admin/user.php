<?php  include 'header.php';  ?>
<?php  include 'nav.php';  ?>
<?php
	$id='';
	$first_name='';
	$last_name='';
	$mobile_no='';
	$email='';
	$address='';
	$delivery_address='';
	$pin_code='';
	$city='';
	$state='';
	$country='';
	$profile_image='';
	$user_type='';
	$created_by='';
	$status='';
	$date_time='';

	if(isset($_GET['action']) && $_GET['action']=='edit')
	{
		$id=$_GET['id'];
		$sql="SELECT * FROM user WHERE id=$id";
		$retval=mysqli_query($conn, $sql);  
	
		if(mysqli_num_rows($retval)>0)
		{
			$row = mysqli_fetch_assoc($retval); 
			
			$id=$row['id'];
			$first_name=$row['first_name'];
			$last_name=$row['last_name'];
			$mobile_no=$row['mobile_no'];
			$email=$row['email'];
			$address=$row['address'];
			$delivery_address=$row['delivery_address'];
			$pin_code=$row['pin_code'];
			$city=$row['city'];
			$state=$row['state'];
			$country=$row['country'];
			$profile_image=$row['profile_image'];
			$user_type=$row['user_type'];
			$status=$row['status'];
			$date_time=$row['date_time'];
		}		
	}
?>

<div class="content-wrapper">
<!-- Main content -->
<section class="content">
<div class="container-fluid">
<div class="row">
	<!-- left column -->
	<div class="col-md-12">
	<!-- general form elements -->
	<div class="card card-primary">
		<div class="card-header">
		<h3 class="card-title">Quick Example</h3>
		</div>
		<!-- /.card-header -->
		<!-- form start -->
		<form id="frm" action="javascript:void(0)" method="post" enctype="multipart/form-data">
		<input type="hidden" name="id" value="<?php echo $id; ?>" id="id" />
		<div class="card-body row">
			<div class="form-group col-md-6">
			<label for="first_name">First Name</label>
			<input type="text" class="form-control" name="first_name" value="<?php echo $first_name; ?>" id="first_name" placeholder="first_name" >

			</div>
			<div class="form-group col-md-6 ">
			<label for="last_name">Last Name</label>
			<input type="text" class="form-control" name="last_name" value="<?php echo $last_name; ?>" id="last_name" placeholder="last_name">
			</div>
			<div class="form-group col-md-6 ">
			<label for="mobile_no">Mobile No.</label>
			<input type="text" class="form-control" name="mobile_no" value="<?php echo $mobile_no; ?>" id="mobile_no" placeholder="mobile_no">
			</div>
			<div class="form-group col-md-6 ">
			<label for="email">Email</label>
			<input type="email" class="form-control" name="email" value="<?php echo $email; ?>" id="email" placeholder="email"> 
			</div>
			<div class="form-group col-md-6 ">
			<label for="address">Address</label>
			<input type="text" class="form-control" name="address" value="<?php echo $address; ?>" id="address" placeholder="address">
			</div>
			<div class="form-group col-md-6 ">
			<label for="delivery_address">Delivery Address</label>
			<input type="text" class="form-control" name="delivery_address" value="<?php echo $delivery_address; ?>" id="delivery_address" placeholder="delivery_address"> 
			</div>
			<div class="form-group col-md-6 ">
			<label for="pin_code">Pin Code</label>
			<input type="text" class="form-control" name="pin_code" value="<?php echo $pin_code; ?>" id="pin_code" placeholder="pin_code">
			</div>
			<div class="form-group col-md-6 ">
			<label for="city">City</label>
			<input type="text" class="form-control" name="city" value="<?php echo $city; ?>" id="city" placeholder="city">
			</div>
			<div class="form-group col-md-6 ">
			<label for="state">State</label>
			<input type="text" class="form-control" name="state" value="<?php echo $state; ?>" id="state" placeholder="state">
			</div>
			<div class="form-group col-md-6 ">
			<label for="country">Country</label>
			<input type="text" class="form-control" name="country" value="<?php echo $country; ?>" id="country" placeholder="country"> 
			</div>
			<div class="form-group col-md-6 ">
			<label for="profile_image">Profile Image</label>
			<input type="file" class="form-control" name="profile_image" value="<?php echo $profile_image; ?>" id="profile_image" style="width:160px"/> 
			</div>
			<div class="form-group col-md-6 ">
			<label for="user_type">User Type</label>
			<select name="user_type"  id="user_type" style="width:160px" >
				<option <?php  if($user_type=='seller'){ echo "selected"; } ?> value="seller">seller</option>
				<option <?php  if($user_type=='customer'){ echo "selected"; } ?> value="customer">customer</option>
				<option <?php  if($user_type=='admin'){ echo "selected"; } ?> value="admin">admin</option>
			</select>
			</div> 
			<div class="form-group col-md-6 ">
				<label for="status">Status : </label>
				<input type="radio" name="status" <?php if($status=='active') echo "checked"; ?> id="active" value="active"/>  
				<label for="active">Active</label>  
				<input type="radio" name="status" <?php if($status=='inactive') echo "checked"; ?> id="inactive" value="inactive"/>  
				<label for="inactive">Inactive</label> 
			</div> 
		<div class="card-footer">
			<input type="submit" name="submit" class="btn btn-primary" value="Submit" id="submit">
		</div>
		</form>
	</div>
	<!-- /.card -->
	</div>
	</div>
	</div>
	</section>
</div>     
         
<?php  include 'footer.php';  ?> 

<script src="https://code.jquery.com/jquery-1.10.2.js"></script>
<script>
	$(document).ready(function()
	{
	<?php
	if(isset($_REQUEST['action'])){
	 if($_REQUEST['action']=='edit'){ ?> 
		get_single_data();
	<?php } ?>
	
	function get_single_data()
	{
			jQuery.ajax
			({  
				url: 'user_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) 
				{
						$("#id").val(res.id);
						$("#first_name").val(res.first_name);
						$("#last_name").val(res.last_name);
						$("#mobile_no").val(res.mobile_no);
						$("#email").val(res.email);
						$("#address").val(res.address);
						$("#delivery_address").val(res.delivery_address);
						$("#pin_code").val(res.pin_code);
						$("#city").val(res.city);
						$("#state").val(res.state);
						$("#country").val(res.country);
						$("#profile_image").val(res.profile_image);
						$("#user_type").val(res.user_type);
						$('input[name=status][value='+res.status+']').attr('checked', true); 
				  }  
			}); 
		}
	<?php } ?>
	
		$("#submit").click(function(e){
			e.preventDefault();

			var formData = new FormData();

			// Append all normal form fields
			var formFields = $("#frm").serializeArray();
			$.each(formFields, function(i, field){
				formData.append(field.name, field.value);
			});

			// Append file
			var profile_image = $('#profile_image')[0].files[0];
			formData.append('profile_image', profile_image);

			$.ajax({
				url: 'user_ajax.php?action=save',
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				cache: false,
				success: function(response){
					$("#frm")[0].reset();
					alert("Saved successfully");
					window.location.href = 'http://localhost/basket/admin/user_list.php';
				}
			});
		});
	}); 
</script>

