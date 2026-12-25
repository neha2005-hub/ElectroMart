<?php  include 'header.php'; ?>
<?php include 'nav.php';  ?>

<div class="content-wrapper">
<div class="card">
              <div class="card-header">
                <h3 class="card-title">Product Details</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
<table id="example1" class="table table-bordered table-striped">
  <tbody>
    <tr>
    	<td>Id</td>
        <td id="id"></td>
    </tr>
     <tr>
    	<td>Image</td>
        <td id="image"></td>
    </tr>
	<tr>
    	<td>Name</td>
        <td id="name"></td>
    </tr>
    <tr>
    	<td>Category</td>
        <td id="category"></td>
    </tr>
    <tr>
    	<td>Print Price</td>
        <td id="print_price"></td>
    </tr>
    <tr>
    	<td>Selling Price</td>
        <td id="selling_price"></td>
    </tr>
    <tr>
    	<td>Delivery Charge</td>
        <td id="delivery_charge"></td>
    </tr>
    <tr>
    	<td>Discription</td>
        <td id="discription"></td>
    </tr>
    <tr>
    	<td>Status</td>
        <td id="status"></td>
    </tr>
   </tbody>
</table>
</div>
</div>
</div>

<?php  include 'footer.php';  ?>

<script>
	jQuery.ajax({  
				url: 'product_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) {
						$("#id").text(res.id);
						$("#image").text(res.image);
						$("#name").text(res.name);
						$("#category").text(res.category);
						$("#print_price").text(res.print_price);
						$("#selling_price").text(res.selling_price);
						$("#delivery_charge").text(res.delivery_charge);
						$("#discription").text(res.discription);
						$("#status").text(res.status);
				  }  
			});
</script> 