<?php  include 'header.php'; ?>
<?php include 'nav.php';  ?>

<div class="content-wrapper">
<div class="card">
              <div class="card-header">
                <h3 class="card-title">User Details</h3>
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
    	<td>First Name</td>
        <td id="first_name"></td>
    </tr>
    <tr>
    	<td>Last Name</td>
        <td id="last_name"></td>
    </tr>
    <tr>
    	<td>Mobile No.</td>
        <td id="mobile_no"></td>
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
    	<td>Delivery Address</td>
        <td id="delivery_address"></td>
    </tr>
    <tr>
    	<td>Pin Code</td>
        <td id="pin_code"></td>
    </tr>
    <tr>
    	<td>City</td>
        <td id="city"></td>
    </tr>
    <tr>
    	<td>State</td>
        <td id="state"></td>
    </tr>
    <tr>
    	<td>Country</td>
        <td id="country"></td>
    </tr>
    <tr>
    	<td>User Type</td>
        <td id="user_type"></td>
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


<script src="https://code.jquery.com/jquery-1.10.2.js"></script>
<script>
	jQuery.ajax({  
				url: 'user_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) {
						$("#id").text(res.id);
						$("#first_name").text(res.first_name);
						$("#last_name").text(res.last_name);
						$("#mobile_no").text(res.mobile_no);
						$("#email").text(res.email);
						$("#address").text(res.address);
						$("#delivery_address").text(res.delivery_address);
						$("#pin_code").text(res.pin_code);
						$("#city").text(res.city);
						$("#state").text(res.state);
						$("#country").text(res.country);
						$("#user_type").text(res.user_type);
						$("#status").text(res.status);
				  }  
			});
</script> 