<?php  

	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'neha';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);

		$first_name=$_REQUEST['first_name'];
		$last_name=$_REQUEST['last_name'];
		$mobile_no=$_REQUEST['mobile_no'];
		$email=$_REQUEST['email'];
		$user_type=$_REQUEST['user_type'];
		$password=$_REQUEST['password'];
		
		$sql='SELECT * FROM user';
		$retval=mysqli_query($conn,$sql);
	
		$sql = 'INSERT INTO	user(first_name,last_name,mobile_no,email,password,user_type) VALUES ("'.$first_name.'","'.$last_name.'","'.$mobile_no.'","'.$email.'","'.$user_type.'","'.$password.'")';
			
			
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
?>
    