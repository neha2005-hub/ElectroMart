<?php  include 'header.php';  ?>
<?php  include 'nav.php';  ?>
<?php

if($_SESSION['user_type']!='customer')
{ 
	$id='';
	$image='';
	$name='';
	$parent_category='';
	$status='';
	$date_time='';
	
	if(isset($_GET['action']) && $_GET['action']=='edit')
	{
		$id=$_GET['id'];
		$sql="SELECT * FROM category WHERE id=$id";
		$retval=mysqli_query($conn, $sql);  
	
		if(mysqli_num_rows($retval)>0)
		{
			$row = mysqli_fetch_assoc($retval); 
			
			$id=$row['id'];
			$image=$row['image'];
			$name=$row['name'];
			$parent_category=$row['parent_category'];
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
                    <label for="image">Image</label>
                  <input type="file" class="form-control" name="image" value="<?php echo $image; ?>" id="image" style="width:160px" >

                  </div>
                  <div class="form-group col-md-6 ">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" name="name" value="<?php echo $name; ?>" id="name" placeholder="name">
                  </div>
                  <div class="form-group col-md-6 ">
                    <label for="parent_category">Parent Category</label>
                    <input type="text" class="form-control" name="parent_category" value="<?php echo $parent_category; ?>" id="parent_category" placeholder="parent_category">
                  </div>
                   <div class="form-group col-md-6 ">
                     <label for="status">Status : </label>
                        <input type="radio" name="status" <?php if($status=='active') echo "checked"; ?> id="active" value="active"/>  
                        <label for="active">Active</label>  
                        <input type="radio" name="status" <?php if($status=='inactive') echo "checked"; ?> id="inactive" value="inactive"/>  
                        <label for="inactive">Inactive</label> 
                  </div> 
                <div class="card-footer">
                  <!-- <input type="submit" name="submit" class="btn btn-primary" value="Submit"> -->
                </div>
              </form>
               <button id="submit">Serialize form values</button>  
			   <div class="cls1"></div> 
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
				url: 'category_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) 
				{
						$("#id").val(res.id);
						$("#image").val(res.image);
						$("#name").val(res.name);
						$("#parent_category").val(res.parent_category);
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
			var image = $('#image')[0].files[0];
			formData.append('image', image);

			$.ajax({
				url: 'category_ajax.php?action=save',
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				cache: false,
				success: function(response){
					$("#frm")[0].reset();
					alert("Saved successfully");
					window.location.href = 'http://localhost/basket/admin/category_list.php';
				}
			});
		});
	}); 
</script>