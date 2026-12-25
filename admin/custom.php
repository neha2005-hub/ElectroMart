<?php
	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'big_shop';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);
	
	if($_REQUEST['action']=='save')
	{
		$id=$_REQUEST['id'];
		$name=$_REQUEST['name'];
		$category=$_REQUEST['category'];
		$print_price=$_REQUEST['print_price'];
		$selling_price=$_REQUEST['selling_price'];
		$delivery_charge=$_REQUEST['delivery_charge'];
		$discription=$_REQUEST['discription'];
		$status=$_REQUEST['status'];
		
		if($_REQUEST['id']!='')
		{
			 $sql = "update product set name='$name',category='$category',print_price='$print_price',selling_price='$selling_price',delivery_charge='$delivery_charge',discription='$discription',status='$status' WHERE id='$id' "; 
			
		}
		else
		{
			$sql = 'INSERT INTO	product(name,category,print_price,selling_price,delivery_charge,discription,status) VALUES ("'.$name.'","'.$category.'","'.$print_price.'","'.$selling_price.'","'.$delivery_charge.'","'.$discription.'","'.$status.'")';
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
		$sql='SELECT * FROM product';
		$retval=mysqli_query($conn,$sql);

		while($row = mysqli_fetch_assoc($retval))
		{
			$data[] = $row ; 
		}
		
		echo json_encode($data);
		
	}
	
	
	if($_REQUEST['action']=='get_single_data')
	{
		$sql='SELECT * FROM product WHERE id='.$_REQUEST['id'];
		$retval=mysqli_query($conn,$sql);

		$row = mysqli_fetch_assoc($retval);
		
		echo json_encode($row);	
	}
	
	
	if($_REQUEST['action']=='delete')
	{
		$sql='DELETE FROM product WHERE id='.$_REQUEST['id'];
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