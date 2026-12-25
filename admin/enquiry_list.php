<?php  include 'header.php';  ?>
<?php  include 'nav.php'; 

 if($_SESSION['user_type']!='customer')
{ ?>
	<div class="content-wrapper">
	<div class="card">
              <div class="card-header">
                <h3 class="card-title">Enquiry</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="enquiry_list" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Subject</th>
                    <th>Email</th>
                    <th>Message</th> 
                    <th>Mobile No.</th>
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
                    <th>Subject</th>
                    <th>Email</th> 
                    <th>Message</th> 
                    <th>Mobile No.</th> 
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
				url: 'enquiry_ajax.php?action=list',  
				type: 'GET', 
				dataType: 'JSON', 
				action: 'save',
				success: function(res) {
					
					var html='';
					
					for(var i=0;i<res.length;i++){
						html +='<tr>';
							html +='<td>'+res[i].id+'</td>';
							html +='<td>'+res[i].name+'</td>';
							html +='<td>'+res[i].subject+'</td>';
							html +='<td>'+res[i].email+'</td>';
							html +='<td>'+res[i].message+'</td>';
							html +='<td>'+res[i].mobile_no+'</td>';
							html +='<td>'+res[i].date_time+'</td>';
							html +='<td><a href="javascript:void(0)" onClick="delete_data(\''+res[i].id+'\')">Delete</a><br>';
							html +='<a href="enquiry_single.php?id='+res[i].id+'">View</a></td>';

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
				url: 'enquiry_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'delete',
						'id' : id,
					  },
				success: function(res) {
					alert(res.message);
					window.location.href = 'http://localhost/basket/admin/enquiry_list.php'	
				  }  
			}); 
	}
	function aferloadDT(){ 
  	$("#enquiry_list").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');  
  }
</script>





