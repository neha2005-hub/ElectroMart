<?php
	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'neha';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);
	
	if($_REQUEST['action']=='save')
	{
		$id=$_REQUEST['id'];
		$wishlist_id=$_REQUEST['wishlist_id'];
		$user_id=$_REQUEST['user_id'];
		$product_id=$_REQUEST['product_id'];
		$created_at=$_REQUEST['created_at'];
		$status=$_REQUEST['status'];
		$date_time=date('d-m-Y h:i:s');
		
		if($_REQUEST['id']!='')
		{
			 $sql = "update wishlist set wishlist_id='$wishlist_id',user_id='$user_id',product_id='$product_id',created_at='$created_at',status='$status',date_time='$date_time' WHERE id='$id' "; 
		}
		else
		{
			$sql = 'INSERT INTO	wishlist(wishlist_id,user_id,product_id,created_at,status,date_time) VALUES ("'.$wishlist_id.'","'.$user_id.'","'.$product_id.'","'.$created_at.'","'.$status.'","'.$date_time.'")';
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
		$sql='SELECT * FROM wishlist';
		$retval=mysqli_query($conn,$sql);

		while($row = mysqli_fetch_assoc($retval))
		{
			$data[] = $row ; 
		}
		
		echo json_encode($data);
	}
	
	
	if($_REQUEST['action']=='get_single_data')
	{
		$sql='SELECT * FROM wishlist WHERE id='.$_REQUEST['id'];
		$retval=mysqli_query($conn,$sql);

		$row = mysqli_fetch_assoc($retval);
		
		echo json_encode($row);	
	}
	
	
	if($_REQUEST['action']=='delete')
	{
		$sql='DELETE FROM wishlist WHERE id='.$_REQUEST['id'];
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