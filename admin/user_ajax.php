<?php
	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'neha';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);
	
	if($_REQUEST['action']=='save')
	{
		$filename = $_FILES["profile_image"]["name"];
		$tempname = $_FILES["profile_image"]["tmp_name"];  
		$path = "product_image/".rand().'-'.$filename;   
		$ret= move_uploaded_file($tempname, $path);

		$id=$_REQUEST['id'];
		$first_name=$_REQUEST['first_name'];
		$last_name=$_REQUEST['last_name'];
		$mobile_no=$_REQUEST['mobile_no'];
		$email=$_REQUEST['email'];
		$address=$_REQUEST['address'];
		$delivery_address=$_REQUEST['delivery_address'];
		$pin_code=$_REQUEST['pin_code'];
		$city=$_REQUEST['city'];
		$state=$_REQUEST['state'];
		$country=$_REQUEST['country'];
		$profile_image=$_REQUEST['profile_image'];
		$user_type=$_REQUEST['user_type'];
		$status=$_REQUEST['status'];
		
		if($_REQUEST['id']!='')
		{
			$sql = "update user set first_name='$first_name',last_name='$last_name',mobile_no='$mobile_no',email='$email',address='$address',delivery_address='$delivery_address',pin_code='$pin_code',city='$city',state='$state',country='$country',profile_image='$path',user_type='$user_type',status='$status' WHERE id='$id' "; 
		}
		else
		{
			$sql = 'INSERT INTO	user(first_name,last_name,mobile_no,email,address,delivery_address,pin_code,city,state,country,profile_image,user_type,status) VALUES ("'.$first_name.'","'.$last_name.'","'.$mobile_no.'","'.$email.'","'.$address.'","'.$delivery_address.'","'.$pin_code.'","'.$city.'","'.$state.'","'.$country.'","'.$path.'","'.$user_type.'","'.$status.'")';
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
		$sql='SELECT * FROM user';
		$retval=mysqli_query($conn,$sql);

		while($row = mysqli_fetch_assoc($retval))
		{
			$data[] = $row ; 
		}
		
		echo json_encode($data);	
	}
	
	
	if($_REQUEST['action']=='get_single_data')
	{
		$sql='SELECT * FROM user WHERE id='.$_REQUEST['id'];
		$retval=mysqli_query($conn,$sql);

		$row = mysqli_fetch_assoc($retval);
		
		echo json_encode($row);	
	}
	
	
	if($_REQUEST['action']=='delete')
	{
		$sql='DELETE FROM user WHERE id='.$_REQUEST['id'];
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