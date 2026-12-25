<?php  include 'header.php';  ?>
<?php  include 'nav.php';  ?>
<?php

if($_SESSION['user_type']!='admin'){ include 'footer.php'; echo "<script>alert('Access denied ')</script>"; echo "Access denied"; die; }
else
{
	$id='';
	$image='';
	$heading='';
	$subheading='';
	$link='';
	$status='';
	$date_time='';

	if(isset($_GET['action']) && $_GET['action']=='edit')
	{
		$id=$_GET['id'];
		$sql="SELECT * FROM banner_master WHERE id=$id";
		$retval=mysqli_query($conn, $sql);  

		if(mysqli_num_rows($retval)>0)
		{
			$row = mysqli_fetch_assoc($retval); 
			
			$id=$row['id'];
			$image=$row['image'];
			$heading=$row['heading'];
			$subheading=$row['subheading'];
			$link=$row['link'];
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
			<h3 class="card-title">Banner Master</h3>
			</div>
			<!-- /.card-header -->
			<!-- form start -->
			<form id="frm" action="javascript:void(0)" method="post" enctype="multipart/form-data">
			<input type="hidden" name="id" value="<?php echo $id; ?>" id="id" /> 
			<input type="hidden" name="img_path" value="<?php echo $image; ?>" id="img_path" />
			<div class="card-body row">
				<div class="form-group col-md-6">
				<label for="image">Image</label>
				<input type="file" class="form-control" name="image" value="<?php echo $image; ?>"  id="image" style="width:160px"/ >

				</div>
				<div class="form-group col-md-6 ">
				<label for="heading">Heading</label>
				<input type="text" class="form-control" name="heading" value="<?php echo $heading; ?>" id="heading" placeholder="heading">
				</div>
				<div class="form-group col-md-6 ">
				<label for="subheading">Subheading</label>
				<input type="text" class="form-control" name="subheading" value="<?php echo $subheading; ?>" id="subheading" placeholder="subheading">
				</div>
				<div class="form-group col-md-6 ">
				<label for="link">Link</label>
				<input type="text" class="form-control" name="link" value="<?php echo $link; ?>" id="link" placeholder="link">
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
<?php } ?>
              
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
				url: 'banner_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) 
				{
						$("#id").val(res.id);
						$("#heading").val(res.heading);
						$("#subheading").val(res.subheading);
						$("#link").val(res.link);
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
				url: 'banner_ajax.php?action=save',
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				cache: false,
				success: function(response){
					$("#frm")[0].reset();
					alert("Saved successfully");
					window.location.href = 'http://localhost/basket/admin/banner_master_list.php';
				}
			});
		});
	}); 
</script> 

