<?php  include 'header.php'; ?>
<?php include 'nav.php';  ?>

<div class="content-wrapper">
<div class="card">
              <div class="card-header">
                <h3 class="card-title">Payment Details</h3>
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
    	<td>Payment Id</td>
        <td id="payment_id"></td>
    </tr>
	<tr>
    	<td>Order Id</td>
        <td id="order_id"></td>
    </tr>
    <tr>
    	<td>User Id</td>
        <td id="user_id"></td>
    </tr>
	<tr>
    	<td>Payment Mode</td>
        <td id="payment_mode"></td>
    </tr>
	<tr>
    	<td>Transaction Id</td>
        <td id="transaction_id"></td>
    </tr>
	<tr>
    	<td>Amount</td>
        <td id="amount"></td>
    </tr>
	<tr>
    	<td>Payment Status</td>
        <td id="payment_status"></td>
    </tr>
	<tr>
    	<td>Created At</td>
        <td id="created_at"></td>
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
				url: 'payment_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) {
						$("#id").text(res.id);
						$("#payment_id").text(res.payment_id);
						$("#order_id").text(res.order_id);
						$("#user_id").text(res.user_id);
						$("#payment_mode").text(res.payment_mode);
						$("#transaction_id").text(res.transaction_id);
						$("#amount").text(res.amount);
						$("#payment_status").text(res.payment_status);
						$("#created_at").text(res.created_at);
						$("#status").text(res.status);
				  }  
			});
</script> 