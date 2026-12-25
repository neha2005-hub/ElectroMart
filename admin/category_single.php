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
    	<td>Image</td>
        <td id="image"></td>
    </tr>
	<tr>
    	<td>Name</td>
        <td id="name"></td>
    </tr>
    <tr>
    	<td>Parent Category</td>
        <td id="parent_category"></td>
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
				url: 'category_ajax.php',  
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
						$("#parent_category").text(res.parent_category);
						$("#status").text(res.status);
				  }  
			});
</script> 