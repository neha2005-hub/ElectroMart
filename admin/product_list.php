<?php  include 'header.php';  ?>
<?php  include 'nav.php'; 
?>

<?php  if($_SESSION['user_type']!='customer')
		{ ?>
			<div class="content-wrapper">
				<div class="card">
              <div class="card-header">
                <h3 class="card-title">DataTable with default features</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="product_list_1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Id</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Print Price</th>
                    <th>Selling Price</th>
                    <th>Delivery Charge</th>
                    <th>Discription</th>
					<th>Is Refundable</th>
					<th>stock</th>
					<th>Created By</th>
                    <th>Status</th>
                    <th>Date & Time</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  
                  <tbody id="data">
                  </tbody>                  
                  
                  <tfoot>
                  <tr>
                  	<th>Id</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Print Price</th>
                    <th>Selling Price</th>
                    <th>Delivery Charge</th>
                    <th>Discription</th>
					<th>Is Refundable</th>
					<th>stock</th>
					<th>Created By</th>
                    <th>Status</th>
                    <th>Date & Time</th>
                    <th>Action</th>
                  </tr>
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
</div>
<?php } ?>
 
<?php  include 'footer.php';  ?>

<script>
	$(document).ready(function()
	{		
			jQuery.ajax({  
				url: 'product_ajax.php?action=list',  
				type: 'GET', 
				dataType: 'JSON', 
				success: function(res) {
					
					var html='';
					
					for(var i=0;i<res.length;i++){
						html +='<tr>';
							html +='<td>'+res[i].id+'</td>';
							html +='<td><img src="'+res[i].image+'" height="50" weight="50"></td>';
							html +='<td>'+res[i].name+'</td>';
							html +='<td>'+res[i].category+'</td>';
							html +='<td>'+res[i].print_price+'</td>';
							html +='<td>'+res[i].selling_price+'</td>';
							html +='<td>'+res[i].delivery_charge+'</td>';
							html +='<td>'+res[i].discription+'</td>';
							html +='<td>'+res[i].is_refundable+'</td>';
							html +='<td>'+res[i].stock+'</td>';
							html +='<td>'+res[i].created_by+'</td>';
							html +='<td>'+res[i].status+'</td>';
							html +='<td>'+res[i].date_time+'</td>';
							html +='<td><a href="add_product.php?action=edit&id='+res[i].id+'">Edit</a><br>';
							html +='<a href="javascript:void(0)" onClick="delete_data(\''+res[i].id+'\')">Delete</a><br>';
							html +='<a href="product_single.php?id='+res[i].id+'">View</a></td>';

						html +='</tr>';
					}
					jQuery('#data').html(html);
					aferloadDT();
				  }  
			}); 
	}); 
	function delete_data(id)
	{
		var condition=confirm('are you sure to delete');
		if(condition==false){ return false ; }
		
		jQuery.ajax({  
				url: 'product_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'delete',
						'id' : id,
					  },
				success: function(res) {
					alert(res.message);
					window.location.href = 'http://localhost/basket/admin/product_list.php'	
				  }  
			}); 
	}
	
  function aferloadDT(){ 
  	$("#product_list_1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');  
  }
	
</script>


