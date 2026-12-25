<?php  include 'header.php'; ?>
<?php include 'nav.php';  ?>

<div class="content-wrapper">
<div class="card">
 <div class="card-header">
    <h3 class="card-title">Website Details</h3>
  </div>
  <div class="card-body">
<table id="example1" class="table table-bordered table-striped">
	<tbody>
      <tr>
    	<td>Id</td>
        <td id="id"></td>
    </tr>
	<tr>
    	<td>Website Name</td>
        <td id="website_name"></td>
    </tr>
    <tr>
    	<td>Website Icon</td>
        <td id="website_icon"></td>
    </tr>
    <tr>
    	<td>Website Logo</td>
        <td id="website_logo"></td>
    </tr>
    <tr>
    	<td>Address 1</td>
        <td id="address_1"></td>
    </tr>
    <tr>
    	<td>Address 2</td>
        <td id="address_2"></td>
    </tr>
    <tr>
    	<td>Phone 1</td>
        <td id="phone_1"></td>
    </tr>
    <tr>
    	<td>Phone 2</td>
        <td id="phone_2"></td>
    </tr>
    <tr>
    	<td>Email 1</td>
        <td id="email_1"></td>
    </tr>
    <tr>
    	<td>Email 2</td>
        <td id="email_2"></td>
    </tr>
    <tr>
    	<td>About Us Content</td>
        <td id="about_us_content"></td>
    </tr>
    <tr>
    	<td>Social Media Content</td>
        <td id="social_media_content"></td>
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
				url: 'website_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : <?php echo $_REQUEST['id']; ?>,
					  },
				success: function(res) {
						$("#id").text(res.id);
						$("#website_name").text(res.website_name);
						$("#website_icon").text(res.website_icon);
						$("#website_logo").text(res.website_logo);
						$("#address_1").text(res.address_1);
						$("#address_2").text(res.address_2);
						$("#phone_1").text(res.phone_1);
						$("#phone_2").text(res.phone_2);
						$("#email_1").text(res.email_1);
						$("#email_2").text(res.email_2);
						$("#about_us_content").text(res.about_us_content);
						$("#social_media_content").text(res.social_media_content);
						$("#status").text(res.status);
				  }  
			});
</script> 