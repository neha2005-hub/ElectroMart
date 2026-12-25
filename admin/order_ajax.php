<?php
	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'neha';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);
	
	if($_REQUEST['action']=='save')
	{
		$id=$_REQUEST['id'];
		$product_id=$_REQUEST['product_id'];
		$order_id=$_REQUEST['order_id'];
		$customer_name=$_REQUEST['customer_name'];
		$mobile_no=$_REQUEST['mobile_no'];
		$pin_code=$_REQUEST['pin_code'];
		$email=$_REQUEST['email'];
		$address=$_REQUEST['address'];
		$address_type=$_REQUEST['address_type'];
		$payment_status=$_REQUEST['payment_status'];
		$shipping_status=$_REQUEST['shipping_status'];
		$booking_status=$_REQUEST['booking_status'];
		
		if($_REQUEST['id']!='')
		{
			 $sql = "update orders set product_id='$product_id',order_id='$order_id',customer_name='$customer_name',mobile_no='$mobile_no',pin_code='$pin_code',email='$email',address='$address',address_type='$address_type',payment_status='$payment_status',shipping_status='$shipping_status',booking_status='$booking_status' WHERE id='$id' "; 
			
		}
		else
		{
			$sql = 'INSERT INTO	orders(product_id,order_id,customer_name,mobile_no,pin_code,email,address,address_type,payment_status,shipping_status,booking_status) VALUES ("'.$product_id.'","'.$order_id.'","'.$customer_name.'","'.$mobile_no.'","'.$pin_code.'","'.$email.'","'.$address.'","'.$address_type.'","'.$payment_status.'","'.$shipping_status.'","'.$booking_status.'")';
		}
		
		if(mysqli_query($conn,$sql))
		{  
			$return=array('status'=>'200','message'=>'Saved successfully');
			echo json_encode($return); 
		}
		else
		{  
			$return=array('status'=>'400','message'=>'Could not insert record');
			echo json_encode($return);
		}
	}
	
	
	if($_REQUEST['action']=='list')
	{
		$sql='SELECT * FROM orders order by id desc';
		$retval=mysqli_query($conn,$sql);

		while($row = mysqli_fetch_assoc($retval))
		{
			$data[] = $row ; 
		}
		
		echo json_encode($data);	
	}
	
	
	if($_REQUEST['action']=='get_single_data')
	{
		$sql='SELECT * FROM orders WHERE id='.$_REQUEST['id'];
		$retval=mysqli_query($conn,$sql);

		$row = mysqli_fetch_assoc($retval);
		
		echo json_encode($row);	
	}
	
	
	if($_REQUEST['action']=='delete')
	{
		$sql='DELETE FROM orders WHERE id='.$_REQUEST['id'];
		if(mysqli_query($conn,$sql))
		{  
			$return=array('status'=>'200','message'=>'Deleted successfully');
			echo json_encode($return); 
		}
		else
		{  
			$return=array('status'=>'400','message'=>'Could not delete record');
			echo json_encode($return);
		}	
	}
?>    