<?php  include 'header.php';  ?>
<?php  include 'nav.php'; 
?>	
		

<div class="content-wrapper">
	<div class="card">
              <div class="card-header">
                <h3 class="card-title">DataTable with default features</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="user_list_1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Id</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Mobile No.</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Delivery Address</th>
                    <th>Pin Code</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Country</th>
                    <th>Profile Image</th>
                    <th>User Type</th>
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
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Mobile No.</th> 
                    <th>Email</th> 
                    <th>Address</th> 
                    <th>Delivery Address</th> 
                    <th>Pin Code</th> 
                    <th>City</th> 
                    <th>State</th> 
                    <th>Country</th> 
                    <th>Profile Image</th> 
                    <th>User Type</th>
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
				url: 'user_ajax.php?action=list',  
				type: 'GET', 
				dataType: 'JSON', 
				success: function(res) {
					
					var html='';
					
					for(var i=0;i<res.length;i++){
						html +='<tr>';
							html +='<td>'+res[i].id+'</td>';
							html +='<td>'+res[i].first_name+'</td>';
							html +='<td>'+res[i].last_name+'</td>';
							html +='<td>'+res[i].mobile_no+'</td>';
							html +='<td>'+res[i].email+'</td>';
							html +='<td>'+res[i].address+'</td>';
							html +='<td>'+res[i].delivery_address+'</td>';
							html +='<td>'+res[i].pin_code+'</td>';
							html +='<td>'+res[i].city+'</td>';
							html +='<td>'+res[i].state+'</td>';
							html +='<td>'+res[i].country+'</td>';
							html +='<td><img src="'+res[i].profile_image+'" height="50" weight="50"></td>';
							html +='<td>'+res[i].user_type+'</td>';
							html +='<td>'+res[i].status+'</td>';
							html +='<td>'+res[i].date_time+'</td>';
							html +='<td><a href="user.php?action=edit&id='+res[i].id+'">Edit</a><br>';
							html +='<a href="javascript:void(0)" onClick="delete_data(\''+res[i].id+'\')">Delete</a><br>';
							html +='<a href="user_single.php?id='+res[i].id+'">View</a></td>';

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
				url: 'user_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'delete',
						'id' : id,
					  },
				success: function(res) {
					alert(res.message);
					window.location.href = 'http://localhost/basket/admin/user_list.php'	
				  }  
			}); 
	}
	
  function aferloadDT(){ 
  	$("#user_list_1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');  
  }
	
</script>





