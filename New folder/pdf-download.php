<?php
include_once('header.php');
include_once('config.php');


?>
	<?php
	           
		if($_REQUEST['uniqe_id'] && $_REQUEST['password'] && $_REQUEST['reg_id']){	
			$uniqe_id=$_REQUEST['uniqe_id'];		
			$password=$_REQUEST['password'];
			$reg_id=$_REQUEST['reg_id'];
			//$type='link';
		// 	print_r($_POST);exit;
		// 	print_r($reg_id);exit;
				
			$Selectsql="Select * from pre_nursery_admission_2025 where uniqe_id='".$uniqe_id."' AND password='".$password."' AND reg_id='".$reg_id."'";
// 			print_r($Selectsql);exit;
			$result=mysqli_query($conn, $Selectsql);
			$row = mysqli_fetch_row($result);
			
			if($row==0 || $row=='NULL'){
				echo '<script type="text/javascript">
							   window.location = "student-login.php?msg=incorrect"
						</script>';
						// echo test;
			}else{  
			 
			   
			    $Selectsql="Select trans_id,reg_id,fa_name,fa_email,fa_mobile,stu_name,uniqe_id from pre_nursery_admission_2025 where uniqe_id='".$uniqe_id."' AND password='".$password."' AND reg_id='" . $reg_id . "'";
			 //   print_r($Selectsql);
			    $id = base64_encode($reg_id);
			    ?>

			 <center>   <p style="font-size: 30px;padding:50px; font-weight:bold;">To download your Admission Form <a
            style="background: #9c3;color: white;padding: 5px;font-weight: bold;"
            href="pdf-generator.php?id=<?php echo $id; ?>">Click Here</a></p></center>
			    <?php
            }
        }	
	?>
		
	
	</div>
</body>
</html>




