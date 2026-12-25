<?php  include 'header.php';  ?>
<?php  include 'nav.php';  ?>

	<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Website Setting</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="frm" action="javascript:void(0)" method="post" enctype="multipart/form-data">
              <input type="hidden" name="id" id="id" /> 
              
				<div class="card-body row">
                  
                  
                  <div class="form-group col-md-6 " style="">
                  <img src="<?php echo $website_icon; ?>" height="200" width="200" ><br>
                    <label for="website_icon_image">Website Icon Image</label>
                    <input type="hidden" name="website_icon_path" id="website_logo_path" />
                    <input type="file" class="form-control" name="website_icon" id="website_icon" style="width:160px"/>
                  </div> 
                  <div class="form-group col-md-6 ">
                  <img src="<?php echo $website_logo; ?>" height="200" width="200" ><br>
                    <label for="website_logo_image">Website Logo Image</label>
                    <input type="hidden" name="website_logo_path" id="website_logo_path" />
                    <input type="file" class="form-control" name="website_logo"  id="website_logo" style="width:160px"/>
                  </div> 
                  
                  <div class="form-group col-md-6">
                    <label for="website_name">Website Name</label>
                  <input type="text" class="form-control" name="website_name" id="website_name" placeholder="website_name">
                  </div>
                  
                  <div class="form-group col-md-6 ">
                    <label for="address_1">Address-1</label>
                    <input type="text" class="form-control" name="address_1" id="address_1" placeholder="address_1">
                  </div>
                  
                  <div class="form-group col-md-6 ">
                    <label for="address_2">Address-2</label>
                    <input type="text" class="form-control" name="address_2" id="address_2" placeholder="address_2">
                  </div>
                  
                  <div class="form-group col-md-6 ">
                    <label for="phone_1">Phone-1</label>
                    <input type="text" class="form-control" name="phone_1" id="phone_1" placeholder="phone_1">
                  </div>
                  
                  <div class="form-group col-md-6 ">
                    <label for="phone_2">Phone-2</label>
                    <input type="text" class="form-control" name="phone_2" id="phone_2" placeholder="phone_2">
                  </div>
                  
                  <div class="form-group col-md-6 ">
                    <label for="email_1">Email-1</label>
                    <input type="email" class="form-control" name="email_1" id="email_1" placeholder="email_1">
                  </div>
                  
                  <div class="form-group col-md-6 ">
                    <label for="email_2">Email-2</label>
                    <input type="email" class="form-control" name="email_2" id="email_2" placeholder="email_2">
                  </div>
                  
                  <div class="form-group col-md-6 ">
                    <label for="about_us_content">About Us Content</label>
                    <input type="text" class="form-control" name="about_us_content" id="about_us_content" placeholder="about_us_content">
                  </div>
                  
                  <div class="form-group col-md-6 ">
                    <label for="social_media_content">Social Media Content</label>
                    <input type="text" class="form-control" name="social_media_content" id="social_media_content" placeholder="social_media_content">
                  </div>
                  <div class="form-group col-md-6 ">
                     <label for="status">Status : </label>
                        <input type="radio" name="status"  id="active" value="active"/>  
                        <label for="active">Active</label>  
                        <input type="radio" name="status"  id="inactive" value="inactive"/>  
                        <label for="inactive">Inactive</label> 
                  </div> 
                
              </form>
              <div class="card-footer">
                  <button id="submit">SAVE</button>
                </div>
            </div>
            <!-- /.card -->
		  </div>
		   </div>
		  </div>
         </section>
      </div>
         
         
<?php  include 'footer.php';  ?> 


<script>
	$(document).ready(function()
	{
		get_single_data();	
		function get_single_data()
	{ 	
			jQuery.ajax
			({  
				url: 'website_ajax.php',  
				type: 'POST', 
				dataType: 'JSON', 
				data: {
						'action' : 'get_single_data',
						'id' : '1',
					  },
				success: function(res) 
				{ 
						$("#id").val(res.id);
						$("#website_name").val(res.website_name);
						$("#address_1").val(res.address_1);
						$("#address_2").val(res.address_2);
						$("#phone_1").val(res.phone_1);
						$("#phone_2").val(res.phone_2);
						$("#email_1").val(res.email_1);
						$("#email_2").val(res.email_2);
						$("#about_us_content").val(res.about_us_content);
						$("#social_media_content").val(res.social_media_content);
						$('input[name=status][value='+res.status+']').attr('checked', true); 
				  }  
			}); 
		}
	
		$("#submit").click(function(e){
			e.preventDefault();

			var formData = new FormData();

			// Append all normal form fields
			var formFields = $("#frm").serializeArray();
			$.each(formFields, function(i, field){
				formData.append(field.name, field.value);
			});

			// Append file
			var website_icon = $('#website_icon')[0].files[0];
			formData.append('website_icon', website_icon);

      var website_logo = $('#website_logo')[0].files[0];
			formData.append('website_logo', website_logo);

			$.ajax({
				url: 'website_ajax.php?action=save',
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				cache: false,
				success: function(response){
					$("#frm")[0].reset();
					alert("Saved successfully");
					window.location.href = 'http://localhost/basket/admin/website_setting.php';
				}
			});
		});	
	}); 
</script>


