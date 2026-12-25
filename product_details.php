<?php  include 'header.php';  ?>

	<!-- banner-2 -->
	<!-- <div class="page-head_agile_info_w3l">

	</div> -->
	<!-- //banner-2 -->
	<!-- Single Page -->
   <?php 
    $id=$_GET['id'];
    $sql="SELECT * FROM product where id=$id";
						$retval=mysqli_query($conn, $sql);  
						$row = mysqli_fetch_object($retval);
						
	 ?>
    
    
	<div class="banner-bootom-w3-agileits">
		<div class="container">
			<div class="col-md-5 single-right-left ">
				<div class="grid images_3_of_2">
					<div class="flexslider">
						<ul class="slides">
							<li data-thumb="admin/<?php echo $row->image; ?>">
								<div class="thumb-image">
									<img src="admin/<?php echo $row->image; ?>" data-imagezoom="true" class="img-responsive" alt=""> </div>
							</li>
							<li data-thumb="admin/<?php echo $row->image; ?>">
								<div class="thumb-image">
									<img src="admin/<?php echo $row->image; ?>" data-imagezoom="true" class="img-responsive" alt=""> </div>
							</li>
							<li data-thumb="admin/<?php echo $row->image; ?>">
								<div class="thumb-image">
									<img src="admin/<?php echo $row->image; ?>" data-imagezoom="true" class="img-responsive" alt=""> </div>
							</li>
						</ul>
						<div class="clearfix"></div>
					</div>
				</div>
			</div>
			<div class="col-md-7 single-right-left simpleCart_shelfItem">
				<h3><?php echo $row->name; ?></h3>
				<p>
					<span class="item_price">INR <?php echo $row->selling_price; ?></span>
					<del>INR <?php echo $row->print_price; ?></del>
					<label><?php echo $row->delivery_charge; ?> delivery charge</label>
				</p>
				
				<div class="product-single-w3l">
					<p><?php echo $row->discription; ?></p>
					<p>
						<i class="fa fa-refresh" aria-hidden="true"></i>This product is
						<label><?php  if($row->is_refundable=='Yes'){ echo "Refundable"; }else{ echo "Non-refundable"; } ?></label>
                        <label><?php echo $row->stock; ?>stock</label>  
					</p>
				</div>
				<div class="occasion-cart">
					<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
							<fieldset>
								<a type="submit" href="checkout.php?id=<?php echo $row->id; ?>" name="submit" value="" class="button" style="background: brown;color: aliceblue;padding: 10px;border-radius: 10px;" >Book Now</a>
							</fieldset>
                            
                     </div>

				</div>

			</div>
			<div class="clearfix"> </div>
		</div>
	</div>
	<!-- //Single Page -->
	<!-- special offers -->
	<div class="featured-section" id="projects">
		<div class="container">
			<!-- tittle heading -->
			<h3 class="tittle-w3l">Add More
				<span class="heading-style">
					<i></i>
					<i></i>
					<i></i>
				</span>
			</h3>
			<!-- //tittle heading -->
			<div class="content-bottom-in">
				<ul id="flexiselDemo1">
					<li>
						<div class="w3l-specilamk">
							<div class="speioffer-agile">
								<a href="checkout.php?id=<?php echo $row->id; ?>">
									<img src="admin/<?php echo $row->image; ?>" alt="" height='100' width='100'>
								</a>
							</div>
							<div class="product-name-w3l">
								<h4>
									<a href="checkout.php?id=<?php echo $row->id; ?>"><?php echo $row->name; ?></a>
								</h4>
								<div class="w3l-pricehkj">
									<h6><?php echo $row->print_price; ?></h6>
									<p><?php echo $row->selling_price; ?></p>
								</div>
								<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
										<fieldset>
												<a type="submit" href="checkout.php?id=<?php echo $row->id; ?>" name="submit" value="" class="button" style="background: brown;color: aliceblue;padding: 10px;border-radius: 10px;" >View</a>
											</fieldset>
								</div>
							</div>
						</div>
					</li>
					<li>
						<div class="w3l-specilamk">
							<div class="speioffer-agile">
								<a href="checkout.php?id=<?php echo $row->id; ?>">
									<img src="admin/<?php echo $row->image; ?>" alt="" height='100' width='100'>
								</a>
							</div>
							<div class="product-name-w3l">
								<h4>
									<a href="checkout.php?id=<?php echo $row->id; ?>"><?php echo $row->name; ?></a>
								</h4>
								<div class="w3l-pricehkj">
									<h6><?php echo $row->print_price; ?></h6>
									<p><?php echo $row->selling_price; ?></p>
								</div>
								<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
										<fieldset>
												<a type="submit" href="checkout.php?id=<?php echo $row->id; ?>" name="submit" value="" class="button" style="background: brown;color: aliceblue;padding: 10px;border-radius: 10px;" >View</a>
											</fieldset>
								</div>
							</div>
						</div>
					</li>
					<li>
						<div class="w3l-specilamk">
							<div class="speioffer-agile">
								<a href="checkout.php?id=<?php echo $row->id; ?>">
									<img src="admin/<?php echo $row->image; ?>" alt="" height='100' width='100'>
								</a>
							</div>
							<div class="product-name-w3l">
								<h4>
									<a href="checkout.php?id=<?php echo $row->id; ?>"><?php echo $row->name; ?></a>
								</h4>
								<div class="w3l-pricehkj">
									<h6><?php echo $row->print_price; ?></h6>
									<p><?php echo $row->selling_price; ?></p>
								</div>
								<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
										<fieldset>
												<a type="submit" href="checkout.php?id=<?php echo $row->id; ?>" name="submit" value="" class="button" style="background: brown;color: aliceblue;padding: 10px;border-radius: 10px;" >View</a>
											</fieldset>
								</div>
							</div>
						</div>
					</li>
				</ul>
			</div>
		</div>
	</div>
	<!-- //special offers -->
    

<?php  include 'footer.php';  ?>	