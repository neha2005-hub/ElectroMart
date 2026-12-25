<?php session_start();
	$host = 'localhost:3306';  
	$user = 'root';  
	$pass = '';    
	$dbname = 'neha';  
  
	$conn = mysqli_connect($host,$user,$pass,$dbname);
	
	if($_REQUEST['action']=='save')
	{


		if(isset( $_FILES["image"]["name"])){

			$filename = $_FILES["image"]["name"];
			$tempname = $_FILES["image"]["tmp_name"];  
			$path = "product_image/".rand().'-'.$filename;   
			$ret= move_uploaded_file($tempname, $path);
		}else{
			$path = $_REQUEST['img_path'];  
		}
		
		/*if ($ret) {
			//echo "Image uploaded successfully";
		}else{
			//echo "Failed to upload image";
			$path=$_POST['img_path'];
		} */
		//if(!isset($_REQUEST['category']))
		// { $_REQUEST['category']='aa';}

		$id=$_REQUEST['id'];
		
		$name=$_REQUEST['name'];
	 	$category=$_REQUEST['category'];
		$print_price=$_REQUEST['print_price'];
		$selling_price=$_REQUEST['selling_price'];
		$delivery_charge=$_REQUEST['delivery_charge'];
		$discription=$_REQUEST['discription'];
		$is_refundable=$_REQUEST['is_refundable'];
		$stock=$_REQUEST['stock'];
		$status=$_REQUEST['status'];
		$created_by=$_SESSION['id'];  
		$date_time=date('d-m-Y h:i:s');

		//echo "id======".$_REQUEST['id'];
		
		if($_REQUEST['id']!='')
		{
			$sql = "update product set image='$path',name='$name',category='$category',print_price='$print_price',selling_price='$selling_price',delivery_charge='$delivery_charge',discription='$discription',is_refundable='$is_refundable',stock='$stock',created_by='$created_by',status='$status',date_time='$date_time' WHERE id='$id' "; 
			
		}
		else
		{
			$sql = 'INSERT INTO	product(image,name,category,print_price,selling_price,delivery_charge,discription,is_refundable,stock,created_by,status,date_time) VALUES ("'.$path.'","'.$name.'","'.$category.'","'.$print_price.'","'.$selling_price.'","'.$delivery_charge.'","'.$discription.'","'.$is_refundable.'","'.$stock.'","'.$created_by.'","'.$status.'","'.$date_time.'")';
		}

		//echo $sql; 
		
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