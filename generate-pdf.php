<?php
require_once('public/mpdf/vendor/autoload.php');
$mpdf = new \Mpdf\Mpdf();
$id=$_GET['id'];
$ids=base64_decode($id);
// To connect DB
	//include_once('config.php');

	                  	$dbhost = 'localhost';
						$dbuser = 'root';
						$dbpass = '';
						$dbname = 'online_reg_form';
						$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
						if(! $conn )
						{
						  die('Could not connect: ' . mysqli_error($conn));
						}
						
						
					

$Query = mysqli_query($conn,"SELECT  `reg_id`, `stu_name`, `stu_dob`, `stu_gen`, `stu_mob`, `stu_email`, `reg_year`, `uniqe_id` 
 							 from registration_form   where uniqe_id='".$ids."' AND t_status=1");
 
$rows = mysqli_fetch_row($Query);

if($rows==Null || $rows==0){
	echo "<p style='text-align:center;color:#000;'>No details available for this Id <a href='index.php'>Click Back to Register</a></p>";
}
else{
	//Registration
	
		$reg_id = $rows[0];
		$stu_name = $rows[1];
		$stu_dob = date("d-m-Y", strtotime($rows[2]));
		$stu_gen = $rows[3];
		$stu_mob = $rows[4];
		$stu_email = $rows[5];
		$reg_year = $rows[6];
		$uniqe_id = $rows[7];


		
		
	
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->SetHTMLHeader('<div style="text-align: right;font-weight:bold;text-transform: uppercase;">Application Number : ' . $reg_id . '</div>');
		$mpdf->SetTitle('Online Admission Registration');
		$mpdf->setFooter('<p style="text-align:center;"></p>');
	
	
		$mpdf->WriteHTML('<HTML><body><div class="container"><table width="100%"><tr><td style="width:85%;"><img src="public/images/title.png" style="" /></td><td style="width:15%;"><img src="https://loretoshimla.org/admission/pre-nursery/public/uploads/2025/studentphoto/' . $stu_photo . '" style="width:125px;height:125px;" /></td></tr></table>



</div></body></HTML>');
	$mpdf->Output('Online Application Form_' . $reg_id . '.pdf', 'I');
		}
?>

<style>
table,tr,td{
   text-transform: uppercase; 
}    
</style>