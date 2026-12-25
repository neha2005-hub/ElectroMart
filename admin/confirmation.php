<?php  
	include 'header.php';

	if(isset($_POST['submit']))
	{
		
		
		$id=$_POST['id'];
		$product_id=$_POST['id'];
		$order_id=uniqid();
		$customer_name=$_POST['customer_name'];
		$mobile_no=$_POST['mobile_no'];
		$pin_code=$_POST['pin_code'];
		$email=$_POST['email'];
		$address=$_POST['address'];
		$address_type=$_POST['address_type'];
		$name_on_card=$_POST['name_on_card'];
		$card_number=$_POST['card_number'];
		$cvv=$_POST['cvv'];
		$expiration_date=$_POST['expiration_date'];
		$payment_status=$_POST['payment_status'];
		$booking_status=$_POST['booking_status'];
		$date_time=date('d-m-Y h:i:s');
		
		
		
		$sql = 'INSERT INTO order(product_id,order_id,customer_name,mobile_no,pin_code,email,address,address_type,name_on_card,card_number,cvv,expiration_date,payment_status,booking_status,date_time)  VALUES ("'.$product_id.'","'.$order_id.'","'.$customer_name.'","'.$mobile_no.'","'.$pin_code.'","'.$email.'","'.$address.'","'.$address_type.'","'.$name_on_card.'","'.$card_number.'","'.$cvv.'","'.$expiration_date.'","'.$payment_status.'","'.$booking_status.'") ';
		
		if(mysqli_query($conn,$sql))
		{  
			echo "<script>alert('Saved successfully')</script>"; 
			echo "<script>window.location.href = 'http://localhost/basket/admin/confirmation.php'</script>"; 
		}
		else
		{  
			echo "<script>alert('Could not insert record: mysqli_error($conn)')</script>";
		}
		
		
	}
	
	
	include 'footer.php';
  
?>



