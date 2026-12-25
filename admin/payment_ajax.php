<?php
	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'neha';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);
	
	if($_REQUEST['action']=='save')
	{
		$id=$_REQUEST['id'];
		$payment_id=$_REQUEST['payment_id'];
		$order_id=$_REQUEST['order_id'];
		$user_id=$_REQUEST['user_id'];
		$payment_mode=$_REQUEST['payment_mode'];
		$transaction_id=$_REQUEST['transaction_id'];
		$amount=$_REQUEST['amount'];
		$payment_status=$_REQUEST['payment_status'];
		$created_at=$_REQUEST['created_at'];
		$status=$_REQUEST['status'];
		$date_time=date('d-m-Y h:i:s');
		
		if($_REQUEST['id']!='')
		{
			 $sql = "update payment set payment_id='$payment_id',order_id='$order_id',user_id='$user_id',payment_mode='$payment_mode',transaction_id='$transaction_id',amount='$amount',payment_status='$payment_status',created_at='$created_at',status='$status',date_time='$date_time' WHERE id='$id' "; 
		}
		else
		{
			$sql = 'INSERT INTO	payment(payment_id,order_id,user_id,payment_mode,transaction_id,amount,payment_status,created_at,status,date_time) VALUES ("'.$payment_id.'","'.$order_id.'","'.$user_id.'","'.$payment_mode.'","'.$transaction_id.'","'.$amount.'","'.$payment_status.'","'.$created_at.'","'.$status.'","'.$date_time.'")';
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
		$sql='SELECT * FROM payment';
		$retval=mysqli_query($conn,$sql);

		while($row = mysqli_fetch_assoc($retval))
		{
			$data[] = $row ; 
		}
		
		echo json_encode($data);
	}
	
	
	if($_REQUEST['action']=='get_single_data')
	{
		$sql='SELECT * FROM payment WHERE id='.$_REQUEST['id'];
		$retval=mysqli_query($conn,$sql);

		$row = mysqli_fetch_assoc($retval);
		
		echo json_encode($row);	
	}
	
	
	if($_REQUEST['action']=='delete')
	{
		$sql='DELETE FROM payment WHERE id='.$_REQUEST['id'];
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