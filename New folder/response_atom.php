<?php
include_once 'header.php';
require_once 'AtomAES.php'; 
$atomenc = new AtomAES();
?>

<!doctype html>
<html lang="en">
<head>
    <title>Atom Paynetz</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<?php
$dbhost = 'localhost';
$dbuser = 'loretoshimla_loretoadmissiononli';
$dbpass = 'YoNEASD0Ggik';
$dbname = 'loretoshimla_admissionOnlinelore';

// Establishing connection
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
if (!$conn) {
    die('Could not connect: ' . mysqli_error($conn));
}

// Decrypting the posted data
$data = $_POST['encData'];
$decrypted = $atomenc->decrypt($data, '5A3894174AD83D6B3F27569B4F881A7F', '5A3894174AD83D6B3F27569B4F881A7F');
$jsonData = json_decode($decrypted, true);

$message = $jsonData['payInstrument']['responseDetails']['message'];
$transactionId = $jsonData['payInstrument']['merchDetails']['merchTxnId'];
$transactionDate = $jsonData['payInstrument']['merchDetails']['merchTxnDate'];
$amount = $jsonData['payInstrument']['payDetails']['amount'];
$mobile = $jsonData['payInstrument']['custDetails']['custMobile'];
$email = $jsonData['payInstrument']['custDetails']['custEmail'];
$pay_id = $jsonData['payInstrument']['payDetails']['atomTxnId'];


if ($message == "SUCCESS") {
    
    try {
        $transQuery = "SELECT trans_id, reg_id, fa_name, fa_email, fa_mobile, stu_name, uniqe_id, dob 
                       FROM pre_nursery_admission_2025 
                       WHERE trans_id='$transactionId'";
        $transResult = mysqli_query($conn, $transQuery);
        $row = mysqli_fetch_row($transResult);

        if ($row) {
            $trans_id = $row[0];
            $reg_id = $row[1];
            $fa_name = $row[2];
            $fa_email = $row[3];
            $fa_mobile = $row[4];
            $stu_name = $row[5];
            $uniqe_id = $row[6];
            $dob = $row[7];

            // Age calculation
            $dob1 = $dob;
            $now = date("Y-m-d");
            $diff = date_diff(date_create($dob1), date_create($now));
            $age = $diff->format('%y') . " Years " . $diff->format('%m') . " months " . $diff->format('%d') . " days";

            $id = base64_encode($reg_id);

            // Generating App ID
            $reg_year = '2025';
            $ACode = "LCSPN0";
            $maxCidQuery = "SELECT MAX(Cid) AS Cid FROM pre_nursery_admission_2025 WHERE reg_year='$reg_year' AND t_status=1";
            $maxCidResult = mysqli_query($conn, $maxCidQuery);
            $cidRow = mysqli_fetch_row($maxCidResult);

            if ($cidRow[0] == null) {
                $GenNo = 1;
                $AppId = $ACode . '1';
            } else {
                $GenNo = $cidRow[0] + 1;
                $AppId = $ACode . $GenNo;
            }

            // Updating transaction with AppId and Cid
            $updateTransIdQuery = "UPDATE pre_nursery_admission_2025 
                                   SET reg_id='$AppId', Cid='$GenNo', t_status=1, pay_date=NOW(), age='$age' , trans_id='$transactionId', message='$message', trans_date='$transactionDate', amount='$amount', pay_id='$pay_id' 
                                   WHERE trans_id='$transactionId' AND t_status=0";
            $updateTransIdResult = mysqli_query($conn, $updateTransIdQuery);

            if (!$updateTransIdResult) {
                echo "<center>Unable to process your request.</center>";
            } else {
                // Fetch final details
                $finalQuery = "SELECT trans_id, reg_id, fa_name, fa_email, fa_mobile, stu_name, uniqe_id, password 
                               FROM pre_nursery_admission_2025 
                               WHERE trans_id='$transactionId'";
                $finalResult = mysqli_query($conn, $finalQuery);
                $row = mysqli_fetch_row($finalResult);

                if ($row) {
                    $trans_id = $row[0];
                    $reg_id = $row[1];
                    $uniqe_id = $row[6];
                    $password = $row[7];
                    
                    $id = base64_encode($reg_id);

                    ?>
                    <div class="text-center alert alert-success" style="border-radius:10px;padding-top: 83px;">
                        <p style="padding-top: 20px;font-size: 20px;font-weight: bold;color: black;">You have registered successfully.</p>
                        <p style="font-size: 17px;font-weight: bold;">Your Registration No is : <?php echo $AppId; ?></p>
                        <p style="font-size: 16px;color: black;font-weight:bold;">Username : <?php echo $uniqe_id; ?></p>
                        <p style="font-size: 16px;color: black;font-weight:bold;">Password : <?php echo $password; ?></p>
                        <p style="font-size: 16px;">To download your Admission Form <a
                                style="background: #9c3;color: white;padding: 5px;font-weight: bold;"
                                href="pdf-generator.php?id=<?php echo $id; ?>">Click Here</a></p>
                    </div>
                    <?php
                }
            }
        }
    } catch (Exception $e) {
        echo "Transaction rolled back";
        exit;
    }

} elseif ($message == "Pending from Bank") {
    echo "<center><p style='text-align:center;color: red;font-size: 16px;'>Your Transaction is Pending. Please wait 15 to 30 minutes</p>
          <br><a href='index-requ.php?transactionid=$transactionId'>Click here to recheck</a></center>";
} else {
    echo "<center><p style='text-align:center;color: red;font-size: 16px;'>Transaction Failed</p></center>";
}

?>

</body>
</html>
