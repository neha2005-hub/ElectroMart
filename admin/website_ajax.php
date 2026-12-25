<?php
	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'neha';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);
	
	if($_REQUEST['action']=='save')
	{
		$filename = $_FILES["website_icon"]["name"];
		$tempname = $_FILES["website_icon"]["tmp_name"];  
		$path1 = "product_image/".rand().'-'.$filename;   
		$ret= move_uploaded_file($tempname, $path1);

		$filename = $_FILES["website_logo"]["name"];
		$tempname = $_FILES["website_logo"]["tmp_name"];  
		$path2 = "product_image/".rand().'-'.$filename;   
		$ret= move_uploaded_file($tempname, $path2);

		$id=$_REQUEST['id'];
		$website_name=$_REQUEST['website_name'];
		$website_icon=$_REQUEST['website_icon'];
		$website_logo=$_REQUEST['website_logo'];
		$address_1=$_REQUEST['address_1'];
		$address_2=$_REQUEST['address_2'];
		$phone_1=$_REQUEST['phone_1'];
		$phone_2=$_REQUEST['phone_2'];
		$email_1=$_REQUEST['email_1'];
		$email_2=$_REQUEST['email_2'];
		$about_us_content=$_REQUEST['about_us_content'];
		$social_media_content=$_REQUEST['social_media_content'];
		$status=$_REQUEST['status'];
		$date_time=date('d-m-Y h:i:s');
		
		if($_REQUEST['id']!='')
		{
			 $sql = "update website_setting set website_name='$website_name',website_icon='$path1',website_logo='$path2',address_1='$address_1',address_2='$address_2',phone_1='$phone_1',phone_2='$phone_2',email_1='$email_1',email_2='$email_2',about_us_content='$about_us_content',social_media_content='$social_media_content',status='$status',date_time='$date_time' WHERE id='$id' "; 
			
		}
		else
		{
			$sql = 'INSERT INTO	website_setting(website_name,website_icon,website_logo,address_1,address_2,phone_1,phone_2,email_1,email_2,about_us_content,social_media_content,status,date_time) VALUES ("'.$website_name.'","'.$path1.'","'.$path2.'","'.$address_1.'","'.$address_2.'","'.$phone_1.'","'.$phone_2.'","'.$email_1.'","'.$email_2.'","'.$about_us_content.'","'.$social_media_content.'","'.$status.'","'.$date_time.'")';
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
	
	if($_REQUEST['action']=='get_single_data')
	{
		$sql='SELECT * FROM website_setting WHERE id='.$_REQUEST['id'];
		$retval=mysqli_query($conn,$sql);

		$row = mysqli_fetch_assoc($retval);
		
		echo json_encode($row);	
	}	
?>    