<?php  
	include 'header.php';

	if(isset($_POST['submit']))
	{
		$product_id=$_POST['id']; 
		
		$order_id=uniqid();
		$customer_name=$_POST['customer_name'];
		$pin_code=$_POST['pin_code'];
		$email=$_POST['email'];
		$address=$_POST['address'];
		$address_type=$_POST['address_type'];
		$payment_status='Pending';
		
		
		$date_time=date('d-m-Y h:i:s');
		
		
		$sql="SELECT * FROM product WHERE id=$product_id";
		$retval=mysqli_query($conn, $sql);  
		$pr = mysqli_fetch_object($retval); 		
		$seller_id=$pr->created_by;
		$product_name=$pr->name;
		$stock=$pr->stock;
		
		
		if($stock>0){
			$shipping_status='Booked';  
			$booking_status='Confirmed'; 
			$stock=$stock-1;
			mysqli_query($conn,"update product set stock='$stock'  where id='$product_id' "); 		
		}else{ $booking_status='Failed'; }
		
		$sql = 'INSERT INTO orders(seller_id,product_name,product_id,order_id,customer_name,pin_code,email,address,address_type,payment_status,shipping_status,booking_status,date_time)  VALUES ("'.$seller_id.'","'.$product_name.'","'.$product_id.'","'.$order_id.'","'.$customer_name.'","'.$pin_code.'","'.$email.'","'.$address.'","'.$address_type.'","'.$payment_status.'","'.$shipping_status.'","'.$booking_status.'","'.$date_time.'") ';
		
		mysqli_query($conn,$sql);
		
	}
	
	
	?>
    
    <?php if($booking_status=='Confirmed'){  ?>
    <div class="well">Thank You Your Order is Confirmed . Shiping Soon.</div>
    <div class="well"> Order Id : - <?php echo $order_id; ?></div>
    <?php } else { ?>
    <div class="well">Sorry Your Order is Not Proceed.</div>
    <div class="well"> Order Id : - <?php echo $order_id; ?></div>
    <?php } ?>
    
    <?php 
	
	include 'footer.php';
  
?>






