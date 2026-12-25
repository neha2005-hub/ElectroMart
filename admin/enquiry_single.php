<?php  include 'header.php'; ?>
<?php include 'nav.php';  ?>

<div class="content-wrapper">
<div class="card">
              <div class="card-header">
                <h3 class="card-title">Enquiry Details</h3>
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
    	<td>Subject</td>
        <td id="subject"></td>
    </tr>
    <tr>
    	<td>Email</td>
        <td id="email"></td>
    </tr>
    <tr>
    	<td>Message</td>
        <td id="message"></td>
    </tr>
    <tr>
    	<td>Mobile No.</td>
        <td id="mobile_no"></td>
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
				url: 'enquiry_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) {
						$("#id").text(res.id);
						$("#name").text(res.name);
						$("#subject").text(res.subject);
						$("#email").text(res.email);
						$("#message").text(res.message);
						$("#mobile_no").text(res.mobile_no);
				  }  
			});
</script> 