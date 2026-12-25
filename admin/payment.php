<?php  include 'header.php';  ?>
<?php  include 'nav.php';  ?>
<?php

	$id='';
	$payment_id='';
	$order_id='';
	$user_id='';
	$payment_mode='';
	$transaction_id='';
	$amount='';
	$payment_status='';
	$created_at='';
	$status='';
	$date_time='';

	if(isset($_GET['action']) && $_GET['action']=='edit')
	{
		$id=$_GET['id'];
		$sql="SELECT * FROM payment WHERE id=$id";
		$retval=mysqli_query($conn, $sql);  

		if(mysqli_num_rows($retval)>0)
		{
			$row = mysqli_fetch_assoc($retval); 
			
			$id=$row['id'];
			$payment_id=$row['payment_id'];
			$order_id=$row['order_id'];
			$user_id=$row['user_id'];
			$payment_mode=$row['payment_mode'];
			$transaction_id=$row['transaction_id'];
			$amount=$row['amount'];
			$payment_status=$row['payment_status'];
			$created_at=$row['created_at'];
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
		<h3 class="card-title">Add Payment</h3>
		</div>
		<!-- /.card-header -->
		<!-- form start -->
		<form id="frm" action="javascript:void(0)" method="post" enctype="multipart/form-data">
		<input type="hidden" name="id" value="<?php echo $id; ?>" id="id" /> 
		<div class="card-body row">
			<div class="form-group col-md-6 ">
				<label for="payment_id">Payment Id</label>
				<input type="text" class="form-control" name="payment_id" value="<?php echo $payment_id; ?>" id="payment_id" placeholder="payment_id">
			</div>
			<div class="form-group col-md-6 ">
				<label for="order_id">Order Id</label>
				<input type="text" class="form-control" name="order_id" value="<?php echo $order_id; ?>" id="order_id" placeholder="order_id">
			</div>
			<div class="form-group col-md-6 ">
				<label for="user_id">User Id</label>
				<input type="text" class="form-control" name="user_id" value="<?php echo $user_id; ?>" id="user_id" placeholder="user_id">
			</div>
			<div class="form-group col-md-6 ">
				<label for="payment_mode">Payment Mode</label><br>
				<input type="radio" name="payment_mode" <?php if($payment_mode=='online') echo "checked"; ?> id="online" value="online"/>  
				Online	 
				<input type="radio" name="payment_mode" <?php if($payment_mode=='cash') echo "checked"; ?> id="cash" value="cash"/>  
				Cash 
			</div> 
			<div class="form-group col-md-6 ">
				<label for="transaction_id">Transaction Id</label>
				<input type="text" class="form-control" name="transaction_id" value="<?php echo $transaction_id; ?>" id="transaction_id" placeholder="transaction_id">
			</div>
			<div class="form-group col-md-6 ">
				<label for="amount">Amount</label>
				<input type="text" class="form-control" name="amount" value="<?php echo $amount; ?>" id="amount" placeholder="amount">
			</div>
			<div class="form-group col-md-6 ">
				<label for="payment_status">Payment Status</label><br>
				<input type="radio" name="payment_status" <?php if($payment_status=='done') echo "checked"; ?> id="done" value="done"/>  
				Done
				<input type="radio" name="payment_status" <?php if($payment_status=='pending') echo "checked"; ?> id="pending" value="pending"/>  
				Pending
			</div> 
			<div class="form-group col-md-6 ">
				<label for="created_at">Created At</label>
				<input type="text" class="form-control" name="created_at" value="<?php echo $created_at; ?>" id="created_at" placeholder="created_at">
			</div>
			<div class="form-group col-md-6 ">
				<label for="status">Status : </label>
				<input type="radio" name="status" <?php if($status=='active') echo "checked"; ?> id="active" value="active"/>  
				<label for="active">Active</label>  
				<input type="radio" name="status" <?php if($status=='inactive') echo "checked"; ?> id="inactive" value="inactive"/>  
				<label for="inactive">Inactive</label> 
			</div> 
		<div class="card-footer">
		<button id="submit">SAVE</button> 
		</div>
		</form>
		
		<div class="cls1"></div>
		<p>
		<a href="#" class="msg"></a>
		</p> 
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
				url: 'payment_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) 
				{
						$("#id").val(res.id);
						$("#payment_id").val(res.payment_id);
						$("#order_id").val(res.order_id);
						$("#user_id").val(res.user_id);
						$("#payment_mode").val(res.payment_mode);
						$("#transaction_id").val(res.transaction_id);
						$("#amount").val(res.amount);
						$("#payment_status").val(res.payment_status);
						$("#created_at").val(res.created_at);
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

			$.ajax({
				url: 'payment_ajax.php?action=save',
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				cache: false,
				success: function(response){
					$("#frm")[0].reset();
					alert("Saved successfully");
					window.location.href = 'http://localhost/basket/admin/payment_list.php';
				}
			});
		});
	}); 
</script> 

