
<?php
include_once 'header.php';
?>
<!doctype html>
<html lang="en">

<head>
    <title>Atom Paynetz</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
  
    <?php
  $merchTxnId = $_GET['unique_id'];
  $amount = 500.00;
  $email = $_GET['email'];
  $mobile = $_GET['mobile'];
  require_once 'AtomAES.php';

  $atomenc = new AtomAES();

  $curl = curl_init();

 $jsondata = '{
	  "payInstrument": {
            "headDetails": {
              "version": "OTSv1.1",      
              "api": "AUTH",  
              "platform": "FLASH"	
            },
            "merchDetails": {
              "merchId": "444015",
              "userId": "444015",
              "password": "09738c79",
              "merchTxnId": "'. $merchTxnId .'",      
              "merchTxnDate": "2021-09-04 20:46:00"
            },
            "payDetails": {
              "amount":  "'. $amount .'",
              "product": "SCHOOL",
              "custAccNo": "05241450000101",
              "txnCurrency": "INR"
            },	
            "custDetails": {
              "custEmail": "'. $email .'",
              "custMobile": "'. $mobile .'"
            },
            "extras": {
              "udf1":"",
              "udf2":"",
              "udf3":"",
              "udf4":"",
              "udf5":""
            }
	     }  
	   }';

    //echo print_r($jsondata);exit;

   $encData = $atomenc->encrypt($jsondata, '671B2F1552F4D3F5F5199016D44F60A2', '671B2F1552F4D3F5F5199016D44F60A2');
        
    curl_setopt_array($curl, array(
    //   CURLOPT_URL => "https://caller.atomtech.in/ots/aipay/auth",
    CURLOPT_URL => "https://payment1.atomtech.in/ots/aipay/auth",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_SSL_VERIFYHOST => 2,
      CURLOPT_SSL_VERIFYPEER => 1,
      CURLOPT_CAINFO => getcwd() . '/cacert.pem',
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => "encData=".$encData."&merchId=444015",
      CURLOPT_HTTPHEADER => array(
        "Content-Type: application/x-www-form-urlencoded"
      ),
    ));
   
    $atomTokenId = null;
    $response = curl_exec($curl);   
 //echo $response;exit;
    $getresp = explode("&", $response); 

  $encresp = substr($getresp[1], strpos($getresp[1], "=") + 1);
 
  
  $decData = $atomenc->decrypt($encresp, '5A3894174AD83D6B3F27569B4F881A7F', '5A3894174AD83D6B3F27569B4F881A7F');

  //echo $decData;      
  
  if (curl_errno($curl)) {
    $error_msg = curl_error($curl);
    echo "error = " . $error_msg;
  }

  if (isset($error_msg)) {
    // TODO - Handle cURL error accordingly
    echo "error = " . $error_msg;
  }

  curl_close($curl);

  $res = json_decode($decData, true);

  if ($res) {
    if ($res['responseDetails']['txnStatusCode'] == 'OTS0000') {
      $atomTokenId = $res['atomTokenId'];
    } else {
      echo "Error getting data";
      $atomTokenId = null;
    }
  }
  ?>
    <div class="container my-5"
        style="border: 7px solid;border-color: rgb(222, 255, 100);background-color: #192646;color: white;font-weight: bold;text-align: center;border-radius: 61px;padding: 23px;">
        <h3 class="" style="color:#00acef;">Merchant Shop</h3>
        <!--<h4 style="color: #f5abab;font-family: roboto;">Note: Dear Parent, Kindly take screenshot of this page and Keep-->
        <!--    it safely for your reference</h4>-->
        <!-- <p>Atom Token Id: <?= $atomTokenId ? $atomTokenId : "No Token" ?></p> -->
        <p>Transaction Id:
            <?= $merchTxnId ?>
        </p>
        <p>Register Email:
            <?= $email ?>
        </p>
        <p>Register Mobile:
            <?= $mobile ?>
        </p>
        <p>Pay Rs.
            <?= $amount ?>
        </p>

        <a name="" id="" class="btn btn-primary" href="javascript:openPay()" role="button">Pay Now</a>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!--<script src="https://pgtest.atomtech.in/staticdata/ots/js/atomcheckout.js"></script>  -->
    <script src="https://psa.atomtech.in/staticdata/ots/js/atomcheckout.js"></script>  
    <script>
    function openPay() {
        console.log('openPay called');
        const options = {
            "atomTokenId": "<?= $atomTokenId ?>",
            "merchId": "444015",
            "custEmail": "<?= $email ?>",
            "custMobile": "<?= $mobile ?>",
            "returnUrl": "https://loretoshimla.org/admission/pre-nursery/response_atom.php"
        }
        let atom = new AtomPaynetz(options, 'uat');
    }
    </script>
    <!-- END -->
</body>

</html>