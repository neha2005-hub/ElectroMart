<?php  include 'header.php'; ?>
<?php include 'nav.php';  ?>

<div class="content-wrapper">
<div class="card">
              <div class="card-header">
                <h3 class="card-title">Category Details</h3>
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
    	<td>Name</td>
        <td id="name"></td>
    </tr>
    <tr>
    	<td>Code</td>
        <td id="code"></td>
    </tr>
    <tr>
    	<td>Expiry Date & Time</td>
        <td id="expiry_date_time"></td>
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
				url: 'coupon_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) {
						$("#id").text(res.id);
						$("#name").text(res.name);
                        $("#code").text(res.code);
						$("#expiry_date_time").text(res.expiry_date_time);
						$("#status").text(res.status);
						$("#date_time").text(res.date_time);
				  }  
			});
</script> 