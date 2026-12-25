<?php
	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'neha';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);
	
	if($_REQUEST['action']=='save')
	{
		$id=$_REQUEST['id'];
		$name=$_REQUEST['name'];
		$code=$_REQUEST['code'];
		$expiry_date_time=$_REQUEST['expiry_date_time'];
        $status=$_REQUEST['status'];
		$date_time=date('d-m-Y h:i:s');
		
		if($_REQUEST['id']!='')
		{
			 $sql = "update coupon set name='$name',code='$code',expiry_date_time='$expiry_date_time',status='$status',date_time='$date_time' WHERE id='$id' "; 
		}
		else
		{
			echo $sql = 'INSERT INTO coupon(name,code,expiry_date_time,status,date_time) VALUES ("'.$name.'","'.$code.'","'.$expiry_date_time.'","'.$status.'","'.$date_time.'")';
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
		$sql='SELECT * FROM coupon';
		$retval=mysqli_query($conn,$sql);

		while($row = mysqli_fetch_assoc($retval))
		{
			$data[] = $row ; 
		}
		
		echo json_encode($data);
	}
	
	
	if($_REQUEST['action']=='get_single_data')
	{
		$sql='SELECT * FROM coupon WHERE id='.$_REQUEST['id'];
		$retval=mysqli_query($conn,$sql);

		$row = mysqli_fetch_assoc($retval);
		
		echo json_encode($row);	
	}
	
	
	if($_REQUEST['action']=='delete')
	{
		$sql='DELETE FROM coupon WHERE id='.$_REQUEST['id'];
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