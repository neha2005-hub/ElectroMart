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
		$subject=$_REQUEST['subject'];
		$email=$_REQUEST['email'];
		$message=$_REQUEST['message'];
		$mobile_no=$_REQUEST['mobile_no'];
		
		if($_REQUEST['id']!='')
		{
			 $sql = "update enquiry set name='$name',subject='$subject',email='$email',message='$message',mobile_no='$mobile_no' WHERE id='$id' "; 
			
		}
		else
		{
			$sql = 'INSERT INTO	enquiry(name,subject,email,message,mobile_no) VALUES ("'.$name.'","'.$subject.'","'.$email.'","'.$message.'","'.$mobile_no.'")';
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
		$sql='SELECT * FROM enquiry';
		$retval=mysqli_query($conn,$sql);

		while($row = mysqli_fetch_assoc($retval))
		{
			$data[] = $row ; 
		}
		
		echo json_encode($data);	
	}
	
	
	if($_REQUEST['action']=='get_single_data')
	{
		$sql='SELECT * FROM enquiry WHERE id='.$_REQUEST['id'];
		$retval=mysqli_query($conn,$sql);

		$row = mysqli_fetch_assoc($retval);
		
		echo json_encode($row);	
	}
	
	
	if($_REQUEST['action']=='delete')
	{
		$sql='DELETE FROM enquiry WHERE id='.$_REQUEST['id'];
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