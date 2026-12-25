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
                    <th>Name</th>
                    <th>Code</th>
                    <th>Expiry Date & Time</th>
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
                    <th>Name</th>
                    <th>Code</th>
                    <th>Expiry Date & Time</th>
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
				url: 'coupon_ajax.php?action=list',  
				type: 'GET', 
				dataType: 'JSON', 
				success: function(res) {
					
					var html='';
					
					for(var i=0;i<res.length;i++){
						html +='<tr>';
							html +='<td>'+res[i].id+'</td>';
							html +='<td>'+res[i].name+'</td>';
							html +='<td>'+res[i].code+'</td>';
							html +='<td>'+res[i].expiry_date_time+'</td>';
                            html +='<td>'+res[i].status+'</td>';
							html +='<td>'+res[i].date_time+'</td>';
							html +='<td><a href="coupon.php?action=edit&id='+res[i].id+'">Edit</a><br>';
							html +='<a href="javascript:void(0)" onClick="delete_data(\''+res[i].id+'\')">Delete</a><br>';
							html +='<a href="coupon_single.php?id='+res[i].id+'">View</a></td>';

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
				url: 'coupon_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'delete',
						'id' : id,
					  },
				success: function(res) {
					alert(res.message);
					window.location.href = 'http://localhost/basket/admin/coupon_list.php'	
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


