<?php  include 'header.php';  ?>


	<!-- banner-2 -->
	<!-- <div class="page-head_agile_info_w3l">

	</div> -->
	<!-- //banner-2 -->
    
	<!-- page -->
	<div class="services-breadcrumb">
		<div class="agile_inner_breadcrumb">
			<div class="container">
				<ul class="w3_short">
					<li>
						<a href="index.php">Home</a>
						<i>|</i>
					</li>
					<li>Checkout</li>
				</ul>
			</div>
		</div>
	</div>
	<!-- //page -->
    
    
	<!-- checkout page -->
    
    
    
    <?php 
    $id=$_GET['id'];
    $sql="SELECT * FROM product where id=$id";
						$retval=mysqli_query($conn, $sql);  
						$row = mysqli_fetch_object($retval);
						
	 ?>
     
     
	<div class="privacy">
		<div class="container">
			<!-- tittle heading -->
			<h3 class="tittle-w3l">Checkout
				<span class="heading-style">
					<i></i>
					<i></i>
					<i></i>
				</span>
			</h3>
			<!-- //tittle heading -->
			<div class="checkout-right">
				<h4>Your shopping cart contains:
					<span>Products</span>
				</h4>
				<div class="table-responsive">
					<table class="timetable_sub">
						<thead>
							<tr>
								<th>SL No.</th>
								<th>Product</th>
								<th>Product Name</th>
                                <th>print price</th>
                                <th>Selling Price</th>
							</tr>
						</thead>
						<tbody>
							<tr class="rem1">
								<td class="invert">1</td>
								<td class="invert-image">
									<a href="single2.html">
										<img src="admin/<?php echo $row->image; ?>" alt=" " class="img-responsive" height='100' width='100'>
									</a>
								</td>
								<td class="invert">
									<?php echo $row->name; ?>
								</td>
								<td class="invert"> INR <?php echo $row->print_price; ?></td>
								<td class="invert"> INR <?php echo $row->selling_price; ?></td>
							</tr>	
						</tbody>
					</table>
				</div>
			</div>
			<div class="checkout-left">
				<div class="address_form_agile">
					<h4>Add a new Details</h4>
					<form action="confirmation.php" method="post" class="creditly-card-form agileinfo_form">
                    	<input type="hidden" name="id" value="<?php echo $id; ?>" id="id" />
						<div class="creditly-wrapper wthree, w3_agileits_wrapper">
							<div class="information-wrapper">
								<div class="first-row">
									<div class="controls">
										<input class="name" type="text" name="customer_name" placeholder="Full Name" required="">
									</div>
									<div class="w3_agileits_card_number_grids">
										<div class="w3_agileits_card_number_grid_left">
											<div class="controls">
												<input type="text" placeholder="Mobile Number" name="mob_number" required="">
											</div>
										</div>
                                        <div class="w3_agileits_card_number_grid_left">
											<div class="controls">
												<input type="text" placeholder="Pin Code" name="pin_code" required="">
											</div>
										</div>
										<div class="w3_agileits_card_number_grid_right">
											<div class="controls">
												<input type="email" placeholder="Email" name="email" required="">
											</div>
										</div>
										<div class="clear"> </div>
									</div>
									<div class="controls">
										<input type="text" placeholder="address" name="address" required="">
									</div>
									<div class="controls">
										<select class="option-w3ls" name="address_type">
											<option>Select Address type</option>
											<option>Office</option>
											<option>Home</option>
											<option>Commercial</option>
										</select>
									</div>
								</div>
								<input type="submit" name="submit" value="Confirm your order" class="submit check_out">
							</div>
						</div>
					</form>
					
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
	</div>
	<!-- //checkout page -->
    
<?php  include 'footer.php';   ?>
	