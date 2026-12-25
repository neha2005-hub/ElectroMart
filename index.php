<?php  include 'header.php'; ?>	   
    
    <!-- banner -->
	<!-- <div id="myCarousel" class="carousel slide" data-ride="carousel">
    	<ol class="carousel-indicators">
			<li data-target="#myCarousel" data-slide-to="0" class="active"></li>
			<li data-target="#myCarousel" data-slide-to="1" class=""></li>
			<li data-target="#myCarousel" data-slide-to="2" class=""></li>
			<li data-target="#myCarousel" data-slide-to="3" class=""></li>
		</ol>
			<div class="carousel-inner" role="listbox">
            <?php
						$sql='SELECT * FROM banner_master ';
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{ 	
							$i=1;										  
							while($row = mysqli_fetch_object($retval)) 
							{ 
								if($i==1)
								{ 
									$act='active';
								}
								else
								{
									$act=''; 
								}
			?>
                            
			<div class="item <?php echo $act; ?> item<?php echo $i; ?>" style="background:-webkit-linear-gradient(rgba(23, 22, 23, 0.2), rgba(23, 22, 23, 0.5)), url(admin/<?php echo $row->image; ?>) no-repeat">	
				<div class="container">
					<div class="carousel-caption">
						<h3><?php echo $row->heading; ?></h3>
						<p><?php echo $row->subheading; ?></p>
						<a class="button2" href="<?php echo $row->link; ?>">Shop Now</a>
					</div>
				</div>
			</div>
            
            <?php $i++;   } } ?>
            
            <a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
			<span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
			<span class="sr-only">Previous</span>
		</a>
		<a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
			<span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
			<span class="sr-only">Next</span>
		</a>
            
		</div>
	</div> -->
	<!-- //banner -->

	<!-- top Products -->
	<div class="ads-grid">
		<div class="container">
			<!-- tittle heading -->
			<h3 class="tittle-w3l">Our Top Products
				<span class="heading-style">
					<i></i>
					<i></i>
					<i></i>
				</span>
			</h3>
			<!-- //tittle heading -->
            
			<!-- product left -->
			<div class="side-bar col-md-3">
				
                 <?php
						$sql='SELECT * FROM product where category=1';
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{										  
							while($row = mysqli_fetch_object($retval)) { ?>
                                    
				<div class="deal-leftmk left-side">
					<h3 class="agileits-sear-head">Special Deals</h3>
					<div class="special-sec1">
						<div class="col-xs-4 img-deals">
							<a href="product_details.php?id=<?php echo $row->id; ?>"><img src="admin/<?php echo $row->image; ?>" height="100" width="75" alt=""></a>
						</div>
						<div class="col-xs-8 img-deal1">
							<h3><a href="product_details.php?id=<?php echo $row->id; ?>"><?php echo $row->name; ?></h3></a>
							<a href="product_details.php?id=<?php echo $row->id; ?>">INR<?php echo $row->print_price; ?></a>
						</div>
						<div class="clearfix"></div>
					</div>
				</div>
                    <?php	}
						}
				  ?>
                
				<!-- //deals -->
			</div>
            <!-- //product left -->
            
            
			<!-- product right -->
			<div class="agileinfo-ads-display col-md-9">
				<div class="wrapper">
					<!-- first section (nuts) -->
					
                    
                    <div class="product-sec1">
						<h3 class="heading-tittle">Mobile</h3>
                        
                        
                        <?php
						$sql='SELECT * FROM product where category=1 LIMIT 3';
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{										  
									while($row = mysqli_fetch_object($retval)) { ?>
                                    
						<div class="col-md-4 product-men">
							<div class="men-pro-item simpleCart_shelfItem">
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
                    
                    
                    
                    <div class="product-sec1">
						<h3 class="heading-tittle">Laptop</h3>
                        
                        
                        <?php
						$sql='SELECT * FROM product where category=2 LIMIT 3';
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{										  
									while($row = mysqli_fetch_object($retval)) { ?>
                                    
						<div class="col-md-4 product-men">
							<div class="men-pro-item simpleCart_shelfItem">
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
										<a href="product_details.php?id=<?php echo $row->id; ?>"><?php echo $row->name; ?></a>
									</h4>
									<div class="info-product-price">
										<span class="item_price">INR <?php echo $row->selling_price; ?></span>
										<del>INR<?php echo $row->print_price; ?></del>
									</div>
									<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
											<fieldset>
												<a type="submit" href="product_details.php?id=<?php echo $row->id; ?>" name="submit" value="" class="button" style="background: brown;color: aliceblue;padding: 10px;border-radius: 10px;" >View Details</a>
											</fieldset>
										</form>
									</div>
								</div>
							</div>
						</div>
                        
                        <?php	}
						}
				  ?>
                 <div class="clearfix"></div>
					</div>
                    
                  
                  
                    <div class="product-sec1">
						<h3 class="heading-tittle">Camera</h3>
                        
                        
                        <?php
						$sql='SELECT * FROM product where category=3 LIMIT 3';
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{										  
									while($row = mysqli_fetch_object($retval)) { ?>
                                    
						<div class="col-md-4 product-men">
							<div class="men-pro-item simpleCart_shelfItem">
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
										<a href="product_details.php?id=<?php echo $row->id; ?>"><?php echo $row->name; ?></a>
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
                    
                    
                    
                    <div class="product-sec1">
						<h3 class="heading-tittle">Washing Machine</h3>
                        
                        
                        <?php
						$sql='SELECT * FROM product where category=4 LIMIT 3';
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{										  
									while($row = mysqli_fetch_object($retval)) { ?>
                                    
						<div class="col-md-4 product-men">
							<div class="men-pro-item simpleCart_shelfItem">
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
										<a href="product_details.php?id=<?php echo $row->id; ?>"><?php echo $row->name; ?></a>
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
                    
                    
                    
                    <div class="product-sec1">
						<h3 class="heading-tittle">TV</h3>
                        
                        
                        <?php
						$sql='SELECT * FROM product where category=5 LIMIT 3';
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{										  
									while($row = mysqli_fetch_object($retval)) { ?>
                                    
						<div class="col-md-4 product-men">
							<div class="men-pro-item simpleCart_shelfItem">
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
										<a href="product_details.php?id=<?php echo $row->id; ?>"><?php echo $row->name; ?></a>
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
                    
                    
                    
                    <div class="product-sec1">
						<h3 class="heading-tittle">Fan</h3>
                        
                        
                        <?php
						$sql='SELECT * FROM product where category=6 LIMIT 3';
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{										  
									while($row = mysqli_fetch_object($retval)) { ?>
                                    
						<div class="col-md-4 product-men">
							<div class="men-pro-item simpleCart_shelfItem">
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
										<a href="product_details.php?id=<?php echo $row->id; ?>"><?php echo $row->name; ?></a>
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

					<!-- //first section (nuts) -->
					
				</div>
			</div>
			<!-- //product right -->
		</div>
	</div>
	<!-- //top products -->
    
    
	<!-- special offers -->
	<div class="featured-section" id="projects">
		<div class="container">
			<!-- tittle heading -->
			<h3 class="tittle-w3l">Special Offers
                                    
				<span class="heading-style">
					<i></i>
					<i></i>
					<i></i>
				</span>
			</h3>
			<!-- //tittle heading -->
            
			<div class="content-bottom-in">
				<ul id="flexiselDemo1">
                <?php
						$sql='SELECT * FROM product order by id DESC LIMIT 10';
						$retval=mysqli_query($conn, $sql);  
						if(mysqli_num_rows($retval)>0)
						{										  
							while($row = mysqli_fetch_object($retval)) { ?>
					<li>
						<div class="w3l-specilamk">
							<div class="speioffer-agile">
								<a href="product_details.php?id=<?php echo $row->id; ?>">
									<img src="admin/<?php echo $row->image; ?>" height="100" width="75" alt="">
								</a>
							</div>
							<div class="product-name-w3l">
								<h4>
									<a href="product_details.php?id=<?php echo $row->id; ?>"><?php echo $row->name; ?></a>
								</h4>
								<div class="w3l-pricehkj">
									<h6>INR <?php echo $row->selling_price; ?></h6>
									<p>INR <?php echo $row->print_price; ?></p>
								</div>
							</div>
						</div>
					</li>
                    <?php	}
						}
				  ?> 
				</ul>
			</div>
		</div>
	</div>
	<!-- //special offers -->
	
	
<?php  include 'footer.php'; ?>