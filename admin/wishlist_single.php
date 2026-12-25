<?php  include 'header.php'; ?>
<?php include 'nav.php';  ?>

<div class="content-wrapper">
<div class="card">
              <div class="card-header">
                <h3 class="card-title">Wishlist Details</h3>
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
    	<td>Wishlist Id</td>
        <td id="wishlist_id"></td>
    </tr>
    <tr>
    	<td>User Id</td>
        <td id="user_id"></td>
    </tr>
	<tr>
    	<td>Product Id</td>
        <td id="product_id"></td>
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
				url: 'wishlist_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) {
						$("#id").text(res.id);
						$("#wishlist_id").text(res.wishlist_id);
						$("#user_id").text(res.user_id);
						$("#product_id").text(res.product_id);
						$("#created_at").text(res.created_at);
						$("#status").text(res.status);
				  }  
			});
</script> 