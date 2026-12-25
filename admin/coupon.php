<?php  include 'header.php';  ?>
<?php  include 'nav.php';  ?>
<?php
if($_SESSION['user_type']!='customer')
{ 
	$id='';
	$name='';
	$code='';
	$expiry_date_time='';
	$status='';
	$date_time='';
    
	if(isset($_GET['action']) && $_GET['action']=='edit')
	{
		$id=$_GET['id'];
		$sql="SELECT * FROM coupon WHERE id=$id";
		$retval=mysqli_query($conn, $sql);  
	
		if(mysqli_num_rows($retval)>0)
		{
			$row = mysqli_fetch_assoc($retval); 
			
			$id=$row['id'];
			$name=$row['name'];
			$code=$row['code'];
			$expiry_date_time=$row['expiry_date_time'];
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
                <h3 class="card-title">Add Product</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="frm" action="javascript:void(0)" method="post" enctype="multipart/form-data">
              <input type="hidden" name="id" value="<?php echo $id; ?>" id="id" /> 
                  <div class="form-group col-md-6 ">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" name="name" value="" id="name" placeholder="name">
                  </div>
                  <div class="form-group col-md-6 ">
                    <label for="code">Code</label>
                    <input type="text" class="form-control" name="code" value="<?php echo $code; ?>" id="code" placeholder="code">
                  </div>
                  <div class="form-group col-md-6 ">
                    <label for="expiry_date_time">Expiry Date & Time</label>
                    <input type="date" class="form-control" name="expiry_date_time" value="<?php echo $expiry_date_time; ?>" id="expiry_date_time" placeholder="expiry_date_time">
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
				url: 'coupon_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) 
				{
						$("#id").val(res.id);
						$("#name").val(res.name);
						$("#code").val(res.code);
						$("#expiry_date_time").val(res.expiry_date_time);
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
				url: 'coupon_ajax.php?action=save',
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				cache: false,
				success: function(response){
					$("#frm")[0].reset();
					alert("Saved successfully");
					window.location.href = 'http://localhost/basket/admin/coupon_list.php';
				}
			});
		});	
	}); 
</script>