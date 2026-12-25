<?php
	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'neha';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);

	if($_REQUEST['action']=='save')
	{
		$filename = $_FILES["image"]["name"];
		$tempname = $_FILES["image"]["tmp_name"];  
		$path = "product_image/".rand().'-'.$filename;   
		$ret= move_uploaded_file($tempname, $path);
		/*if ($ret) {
			//echo "Image uploaded successfully";
		}else{
			//echo "Failed to upload image";
			$path=$_POST['img_path'];
		} */
		
		$id=$_POST['id'];
		$image=$_POST['image'];
		$name=$_POST['name'];
		$parent_category=$_POST['parent_category'];
		$status=$_POST['status'];
		$date_time=date('d-m-Y h:i:s');
		
		if($_REQUEST['id']!='')
		{
			$sql = "update category set image='$path',name='$name',parent_category='$parent_category',status='$status',date_time='$date_time' WHERE id='$id' "; 
		}
		else
		{
			$sql = 'INSERT INTO	category(image,name,parent_category,status,date_time) VALUES ("'.$path.'","'.$name.'","'.$parent_category.'","'.$status.'","'.$date_time.'")';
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
		$sql='SELECT * FROM category';
		$retval=mysqli_query($conn,$sql);

		while($row = mysqli_fetch_assoc($retval))
		{
			$data[] = $row ; 
		}
		
		echo json_encode($data);	
	}
		
		
	if($_REQUEST['action']=='get_single_data')
	{
		$sql='SELECT * FROM category WHERE id='.$_REQUEST['id'];
		$retval=mysqli_query($conn,$sql);

		$row = mysqli_fetch_assoc($retval);
		
		echo json_encode($row);	
	}
	
	
	if($_REQUEST['action']=='delete')
	{
		$sql='DELETE FROM category WHERE id='.$_REQUEST['id'];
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