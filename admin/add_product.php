<?php  include 'header.php';  ?>
<?php  include 'nav.php';  ?>
<?php
if($_SESSION['user_type']!='customer')
{ 
	$id='';
	$image='';
	$name='';
	$category='';
	$print_price='';
	$selling_price='';
	$delivery_charge='';
	$discription='';
	$is_refundable='';
	$stock='';
	$status='';
	$date_time='';

	if(isset($_GET['action']) && $_GET['action']=='edit')
	{
		$id=$_GET['id'];
		$sql="SELECT * FROM product WHERE id=$id";
		$retval=mysqli_query($conn, $sql);  
	
		if(mysqli_num_rows($retval)>0)
		{
			$row = mysqli_fetch_assoc($retval); 
			
			$id=$row['id'];
			$image=$row['image'];
			$name=$row['name'];
			$category=$row['category'];
			$print_price=$row['print_price'];
			$selling_price=$row['selling_price'];
			$delivery_charge=$row['delivery_charge'];
			$discription=$row['discription'];
			$is_refundable=$row['is_refundable'];
			$stock=$row['stock'];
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
              <input type="hidden" name="img_path" value="<?php echo $image; ?>" id="img_path" />
                <div class="card-body row">
                  <div class="form-group col-md-6">
                    <label for="image">Image</label>
                  <input type="file" class="form-control" name="image" value="<?php echo $image; ?>"  id="image" style="width:160px"/ >

                  </div>
                  <div class="form-group col-md-6 ">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" name="name" value="<?php echo $name; ?>" id="name" placeholder="name">
                  </div>
                 <div class="form-group col-md-6 ">
                    <label for="Category">Category</label>
                    <select name="category"  id="category" style="width:160px" >
                    <?php
                    	$sql='SELECT * FROM category';
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{	 while($row = mysqli_fetch_object($retval)) { ?>
						<option <?php  if($category==$row->id){ echo "selected"; } ?> value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
                        
                        <?php } } ?>
					</select>
                  </div> 
                  <div class="form-group col-md-6 ">
                    <label for="print_price">Print Price</label>
                    <input type="text" class="form-control" name="print_price" value="<?php echo $print_price; ?>" id="print_price" placeholder="print_price">
                  </div>
                  <div class="form-group col-md-6 ">
                    <label for="selling_price">Selling Price</label>
                    <input type="text" class="form-control" name="selling_price" value="<?php echo $selling_price; ?>" id="selling_price" placeholder="selling_price">
                  </div> 
                  <div class="form-group col-md-6 ">
                    <label for="delivery_charge">Delivery Charge</label>
                    <input type="text" class="form-control" name="delivery_charge" value="<?php echo $delivery_charge; ?>" id="delivery_charge" placeholder="delivery_charge">
                  </div> 
                  <div class="form-group col-md-6 ">
                    <label for="discription">Discription</label>
                    <input type="text" class="form-control" name="discription" value="<?php echo $discription; ?>" id="discription" placeholder="discription">
                  </div>
				  <div class="form-group col-md-6 ">
                    <label for="is_refundable">Is Refundable : </label>
					<input type="radio" name="is_refundable" <?php if($is_refundable=='yes') echo "checked"; ?> id="yes" value="yes"/>  
					<label for="yes">Yes</label>  
					<input type="radio" name="is_refundable" <?php if($is_refundable=='no') echo "checked"; ?> id="no" value="no"/>  
					<label for="no">No</label> 
                  </div> 
				  <div class="form-group col-md-6 ">
                    <label for="stock">Stock</label>
                    <input type="text" class="form-control" name="stock" value="<?php echo $stock; ?>" id="stock" placeholder="stock">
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
				url: 'product_ajax.php',  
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
						$("#category").val(res.category);
						$("#print_price").val(res.print_price);
						$("#selling_price").val(res.selling_price);
						$("#delivery_charge").val(res.delivery_charge);
						$("#discription").val(res.discription);
						$("#is_refundable").val(res.is_refundable);
						$("#stock").val(res.stock);
						$('input[name=status][value='+res.status+']').attr('checked', true); 
				  }  
			}); 
		}
	<?php } ?>
	
		/*$("#submit").click(function()
		{
			var formval= $("#frm").serialize(); 
			var image = $('#image').prop('files')[0];
			jQuery.ajax({  
				url: 'product_ajax.php?action=save',  
				type: 'POST', 

				//dataType: 'JSON',
				contentType: false,
        	 	processData: false,
				enctype: 'multipart/form-data',
				data: formval,
				success: function(res) {
					//alert(res.message);
					$('#frm')[0].reset();
					//window.location.href = 'http://localhost/basket/admin/product_list.php'
				  }  
			}); 
		});	 */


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
				url: 'product_ajax.php?action=save',
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				cache: false,
				success: function(response){
					$("#frm")[0].reset();
					alert("Saved successfully");
					window.location.href = 'http://localhost/basket/admin/product_list.php';
				}
			});
		});
	}); 
</script>