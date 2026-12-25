<?php  include 'header.php';  ?>
<?php  include 'nav.php'; ?>

<div class="content-wrapper">
	<div class="card">
		<div class="card-header">
		<h3 class="card-title">Wishlist</h3>
		</div>
		<!-- /.card-header -->
		<div class="card-body">
		<table id="wish_list" class="table table-bordered table-striped">
			<thead>
			<tr>
			<th>Id</th>
			<th>Wishlist Id</th>
			<th>User Id</th>
			<th>Product Id</th>
			<th>Created At</th>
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
			<th>Wishlist Id</th>
			<th>User Id</th>
			<th>Product Id</th>
			<th>Created At</th>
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
 
<?php  include 'footer.php';  ?>


<script>
	$(document).ready(function()
	{		
			jQuery.ajax({  
				url: 'wishlist_ajax.php?action=list',  
				type: 'GET', 
				dataType: 'JSON', 
				success: function(res) {
					
					var html='';
					
					for(var i=0;i<res.length;i++){
						html +='<tr>';
							html +='<td>'+res[i].id+'</td>';
							html +='<td>'+res[i].wishlist_id+'</td>';
							html +='<td>'+res[i].user_id+'</td>';
							html +='<td>'+res[i].product_id+'</td>';
							html +='<td>'+res[i].created_at+'</td>';
							html +='<td>'+res[i].status+'</td>';
							html +='<td>'+res[i].date_time+'</td>';
							html +='<td><a href="add_wishlist.php?action=edit&id='+res[i].id+'">Edit</a><br>';
							html +='<a href="javascript:void(0)" onClick="delete_data(\''+res[i].id+'\')">Delete</a><br>';
							html +='<a href="wishlist_single.php?id='+res[i].id+'">View</a></td>';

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
				url: 'wishlist_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'delete',
						'id' : id,
					  },
				success: function(res) {
					alert(res.message);
					window.location.href = 'http://localhost/basket/admin/wish_list.php'	
				  }  
			}); 
	}
	
	function aferloadDT(){ 
  	$("#wish_list").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');  
  }
</script>





