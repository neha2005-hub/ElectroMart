<?php  include 'header.php';  ?>
<?php  include 'nav.php';  ?>
<?php

	$id='';
	$review_id='';
	$user_id='';
	$product_id='';
	$rating='';
	$comment='';
	$created_at='';
	$status='';
	$date_time='';

	if(isset($_GET['action']) && $_GET['action']=='edit')
	{
		$id=$_GET['id'];
		$sql="SELECT * FROM review WHERE id=$id";
		$retval=mysqli_query($conn, $sql);  

		if(mysqli_num_rows($retval)>0)
		{
			$row = mysqli_fetch_assoc($retval); 
			
			$id=$row['id'];
			$review_id=$row['review_id'];
			$user_id=$row['user_id'];
			$product_id=$row['product_id'];
			$rating=$row['rating'];
			$comment=$row['comment'];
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
		<h3 class="card-title">Add Review</h3>
		</div>
		<!-- /.card-header -->
		<!-- form start -->
		<form id="frm" action="javascript:void(0)" method="post" enctype="multipart/form-data">
		<input type="hidden" name="id" value="<?php echo $id; ?>" id="id" /> 
		<div class="card-body row">
			<div class="form-group col-md-6 ">
			<label for="review_id">Review Id</label>
			<input type="text" class="form-control" name="review_id" value="<?php echo $review_id; ?>" id="review_id" placeholder="review_id">
			</div>
			<div class="form-group col-md-6 ">
			<label for="user_id">User Id</label>
			<input type="text" class="form-control" name="user_id" value="<?php echo $user_id; ?>" id="user_id" placeholder="user_id">
			</div>
			<div class="form-group col-md-6 ">
			<label for="product_id">Product Id</label>
			<input type="text" class="form-control" name="product_id" value="<?php echo $product_id; ?>" id="product_id" placeholder="product_id">
			</div> 
			<div class="form-group col-md-6 ">
			<label for="rating">Rating</label><br>
			<select name="rating"  id="rating">
				<option value="1">⭐</option>
				<option value="2">⭐⭐</option>
				<option value="3">⭐⭐⭐</option>
				<option value="4">⭐⭐⭐⭐</option>
				<option value="5">⭐⭐⭐⭐⭐</option>
			</select>
			</div>
			<div class="form-group col-md-6 ">
			<label for="comment">Comment</label><br>
			<textarea name="comment" rows="4" cols="80" value="<?php echo $comment; ?>" id="comment" placeholder="Write your comment here..."></textarea>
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
				url: 'review_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) 
				{
						$("#id").val(res.id);
						$("#review_id").val(res.review_id);
						$("#user_id").val(res.user_id);
						$("#product_id").val(res.product_id);
						$("#rating").val(res.rating);
						$("#comment").val(res.comment);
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
				url: 'review_ajax.php?action=save',
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				cache: false,
				success: function(response){
					$("#frm")[0].reset();
					alert("Saved successfully");
					window.location.href = 'http://localhost/basket/admin/review_list.php';
				}
			});
		});
	}); 
</script> 

