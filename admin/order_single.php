<?php  include 'header.php'; ?>
<?php include 'nav.php';  ?>

<div class="content-wrapper">
<div class="card">
              <div class="card-header">
                <h3 class="card-title">Order Details</h3>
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
    	<td>Product Id</td>
        <td id="product_id"></td>
    </tr>
    <tr>
    	<td>Order Id</td>
        <td id="order_id"></td>
    </tr>
    <tr>
    	<td>Customer Name</td>
        <td id="customer_name"></td>
    </tr>
    <tr>
    	<td>Mobile No.</td>
        <td id="mobile_no"></td>
    </tr>
    <tr>
    	<td>Pin Code</td>
        <td id="pin_code"></td>
    </tr>
    <tr>
    	<td>Email</td>
        <td id="email"></td>
    </tr>
    <tr>
    	<td>Address</td>
        <td id="address"></td>
    </tr>
    <tr>
    	<td>Address Type</td>
        <td id="address_type"></td>
    </tr>
    <tr>
    	<td>Payment Status</td>
        <td id="payment_status"></td>
    </tr>
    <tr>
    	<td>Shipping Status</td>
        <td id="shipping_status"></td>
    </tr>
    <tr>
    	<td>Booking Status</td>
        <td id="booking_status"></td>
    </tr>
   </tbody>
</table>
</div>
</div>
</div>

<?php  include 'footer.php';  ?>


<script>
	jQuery.ajax({  
				url: 'order_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) {
						$("#id").text(res.id);
						$("#product_id").text(res.product_id);
						$("#order_id").text(res.order_id);
						$("#customer_name").text(res.customer_name);
						$("#mobile_no").text(res.mobile_no);
						$("#pin_code").text(res.pin_code);
						$("#email").text(res.email);
						$("#address").text(res.address);
						$("#address_type").text(res.address_type);
						$("#payment_status").text(res.payment_status);
                        $("#shipping_status").text(res.shipping_status);
						$("#booking_status").text(res.booking_status);
				  }  
			});
</script> 