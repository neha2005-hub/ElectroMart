<?php  include 'header.php';  ?>

	<!-- page -->
	<div class="services-breadcrumb">
		<div class="agile_inner_breadcrumb">
			<div class="container">
				<ul class="w3_short">
					<li>
						<a href="index.html">Home</a>
						<i>|</i>
					</li>
					<li><?php if(isset($_REQUEST['cat_name'])){ echo $_REQUEST['cat_name']; } else { echo "All Items"; } ?></li>
				</ul>
			</div>
		</div>
	</div>
	<!-- //page -->
    
	<!-- top Products -->
	<div class="ads-grid">
		<div class="container">
			<h3 class="tittle-w3l"><?php if(isset($_REQUEST['cat_name'])){ echo $_REQUEST['cat_name']; } else { echo "All Items"; } ?>
				<span class="heading-style">
					<i></i>
					<i></i>
					<i></i>
				</span>
			</h3>
			<div class="agileinfo-ads-display col-md-"12>
				<div class="wrapper">
                    <div class="product-sec1">                        
                        <?php
						if(isset($_REQUEST['cat_id'])){ $wh="WHERE id=".$_REQUEST['cat_id']; } else {  $wh=''; }
						
						$sql="SELECT * FROM product $wh ";
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{										  
									while($row = mysqli_fetch_object($retval)) { ?>
                                    
						<div class="col-md-3 product-men" style=" ">
							<div class="men-pro-item simpleCart_shelfItem" style="background: antiquewhite;padding: 20px;border-radius: 10px;">
								<div class="men-thumb-item">
									<img src="admin/<?php echo $row->image; ?>" height="100" width="75" alt="">
									<div class="men-cart-pro">
										<div class="inner-men-cart-pro">
											<a href="product_details.php?id=<?php echo $row->id; ?>" class="link-product-add-cart">View</a>
										</div>
									</div>
									<span class="product-new-top">New</span>
								</div>
								<div class="item-info-product ">
									<h4>
										<a href="product_details.php?id=<?php echo $row->id; ?>"><?php echo $row->name ?></a>
									</h4>
									<div class="info-product-price">
										<span class="item_price">INR <?php echo $row->selling_price; ?></span>
										<del>INR<?php echo $row->print_price; ?></del>
									</div>
									<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
											<fieldset>
												<a type="submit" href="product_details.php?id=<?php echo $row->id; ?>" name="submit" value="" class="button" style="background: brown;color: aliceblue;padding: 10px;border-radius: 10px;" >View Details</a>
											</fieldset>
									</div>
								</div>
							</div>
						</div>
                        <?php	}
						}
				  ?>
                 <div class="clearfix"></div>
					</div>
        
				</div>
			</div>
			<!-- //product right -->
		</div>
	</div>
	<!-- //top products -->
    

    
<?php  include 'footer.php';  ?>
	