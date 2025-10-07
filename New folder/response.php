<?php
include_once('header.php'); ?>

<?php
require_once 'transaction-response.php';
$transactionResponse = new TransactionResponse();
 $transactionResponse->setRespHashKey("KEYRESP123657234");
// $transactionResponse->setRespHashKey("8bc0a4820471f65ed8");
if ($transactionResponse->validateResponse($_POST)) {
	$data = $_POST;


	$trans_id = $data['mer_txn'];
	$pay_id = $data['ipg_txn_id'];
	$amount = $data['amt'];
	$pay_date = $data['date'];
    $date_time = date("Y-m-d H:i:s", strtotime($pay_date));

// print_r($_POST);exit;


	$FTransId = base64_encode($trans_id);
	$f_code = $data['f_code'];
	if ($f_code == 'Ok') {
		$dbhost = 'localhost';
        $dbuser = 'loretoshimla_loretoadmissiononli';
        $dbpass = 'YoNEASD0Ggik';
        $dbname = 'loretoshimla_admissionOnlinelore';
        $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
        if (!$conn) {
            die('Could not connect: ' . mysqli_error());
        }

		try {

			//mysqli_query($conn,"begin");
			$GetTransIdIdQuery = mysqli_query($conn, "Select trans_id,reg_id,fa_name,fa_email,fa_mobile,stu_name,uniqe_id,dob from pre_nursery_admission_2025 where trans_id='" . $trans_id . "';");
			//print_r($GetTransIdIdQuery);exit;
			$row = mysqli_fetch_row($GetTransIdIdQuery);
			$trans_id = $row[0];
			$reg_id = $row[1];
			$fa_name = $row[2];
			$fa_email = $row[3];
			$fa_mobile = $row[4];
			$stu_name = $row[5];
			$uniqe_id = $row[6];
			$dob = $row[7];
			
			
				//Age Calculation
            	// Define the date of birth
            	$dob1 = $dob;
            // 	print_r($dob1);exit;
            
            	// Get today's date
            	$now = date("Y-m-d");
            
            	// Calculate the time difference between the two dates
            	$diff = date_diff(date_create($dob1), date_create($now));
            
            	// Get the age in years, months and days
            	$age = $diff->format('%y') . " Years " . $diff->format('%m') . " months " . $diff->format('%d') . " days";
            			
            			
            // 			print_r($age);exit;

			$id = base64_encode($reg_id);
			if ($row == Null || $row == 0) {

				echo "<center><p style='text-align:center;color: red;font-size: 16px;'>Transaction Failed. <b><a href='failed-process.php?id='" . $id . "''>Click here to Pay Registration Fee</a></p>.</center>";
			} else {


				$reg_year = '2025';
				$ACode = "LCSPN0";
				$sql = "Select max(Cid) as Cid from pre_nursery_admission_2025 where reg_year='" . $reg_year . "' AND t_status=1";
				$Results = mysqli_query($conn, $sql);
				$row = mysqli_fetch_row($Results);
				//print_r($sql);exit;
				//$row = mysqlii_fetch_row($GetIdQuery);
				$reg_id = $row[0];
				if ($reg_id == Null || $reg_id == 0) {
					$AppId = $ACode . '1';
					$GenNo = 1;
					//echo "here";
				} else {
					$GenNo = $row[0] + 1;
					$AppId = $ACode . $GenNo;
					$Cid = $row[0] + 1;
					//echo "1";
				}






				$InsertTransIdQuery = "UPDATE pre_nursery_admission_2025 set reg_id='" . $AppId . "',Cid='" . $GenNo . "',t_status=1,amount='" . $amount . "',pay_date='" . $date_time . "',age='" . $age . "',pay_id='" . $pay_id . "'  where trans_id='" . $trans_id . "' AND t_status=0";
				// PRINT_R($InsertTransIdQuery);
				// exit;
				$InsertIdQueryResults = mysqli_query($conn, $InsertTransIdQuery);
				if (!$InsertIdQueryResults) {
					echo "<center>unable to process Your Request.</center>";
				} else {
					$GetTransIdIdQuery = mysqli_query($conn, "Select trans_id,reg_id,fa_name,fa_email,fa_mobile,stu_name,uniqe_id,password from pre_nursery_admission_2025 where trans_id='" . $trans_id . "';");
					// 		print_r($GetTransIdIdQuery);exit;
					$row = mysqli_fetch_row($GetTransIdIdQuery);
					$trans_id = $row[0];
					$reg_id = $row[1];
					$fa_name = $row[2];
					$fa_email = $row[3];
					$fa_mobile = $row[4];
					$stu_name = $row[5];
					$uniqe_id = $row[6];
					$password = $row[7];

					$id = base64_encode($reg_id);
					if ($row == Null || $row == 0) {

						echo "<center><p style='text-align:center;color: red;font-size: 16px;'>Transaction Failed. <b><a href='failed-process.php?id='" . $id . "''>Click here to Pay Registration Fee</a></p>.</center>";
					} else {
						?>
<div class="text-center alert alert-success" style="border-radius:10px;padding-top: 83px;">
    <p style="padding-top: 20px;font-size: 20px;font-weight: bold;color: black;">You have registered Successfully.</p>
    <p style="font-size: 17px;font-weight: bold;">Your Registration No is :
        <?php echo $AppId; ?></p>
    <p style="font-size: 16px;color: black;font-weight:bold;">Username  : <?php echo $uniqe_id; ?></p>
	<p style="font-size: 16px;color: black;font-weight:bold;">Password  : <?php echo $password; ?></p>
    <p style="font-size: 16px;">To download your Admission Form <a
            style="background: #9c3;color: white;padding: 5px;font-weight: bold;"
            href="pdf-generator.php?id=<?php echo $id; ?>">Click Here</a></p>

</div>
<?php
					}
				}
			}
		} catch (Exception $e) {
			echo "transaction rolled back";
			exit;
		}
	} else {
		echo "<center><p style='text-align:center;color: red;font-size: 16px;'>Transaction Failed. <b><a href='failed-process.php?id=" . $FTransId . "'>Click here to Pay Registration Fee</a></p>.</center>";
	}
} else {
	echo "Invalid Signature";
}
?>
<div class="copyright">
    <p style="text-align: center;">©
        <?php echo date('Y'); ?> Online Admission Registration. All rights reserved | Design by <a
            href="https://www.boscosofttech.com/">Boscosofttech
    </p>
</div>
<?php //include_once('footer.php');?>

<style>
.btn-primary {
    padding: 5px;
    border: 2px solid #00ffcf;
    font-weight: bold;
}
</style>