<?php
include_once('header.php');?>

				<?php
				require_once 'transaction-response.php';
				$transactionResponse = new TransactionResponse();
				// $transactionResponse->setRespHashKey("ec9b2fbfcb9bd7974e");
				$transactionResponse->setRespHashKey("KEYRESP123657234");
				if($transactionResponse->validateResponse($_POST)){
				   $data=$_POST;
					//print_r($data);
					
					$trans_id=$data['mer_txn'];
					$FTransId=base64_encode($trans_id);
					$f_code=$data['f_code'];
					if($f_code=='Ok'){
						$dbhost = 'localhost';
						$dbuser = 'root';
						$dbpass = '';
						$dbname = 'online_reg_form';
						$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
						if(! $conn )
						{
						  die('Could not connect: ' . mysqli_error($conn));
						}
						
					try{
					
						//mysqli_query($conn,"begin");
						$GetTransIdIdQuery=mysqli_query($conn,"Select trans_id,reg_id,stu_name,stu_email,stu_mob,uniqe_id from registration_form where trans_id='".$trans_id."';");
				// 		print_r($GetTransIdIdQuery);exit;
						$row = mysqli_fetch_row($GetTransIdIdQuery);
						$trans_id=$row[0];
						$reg_id=$row[1];
						$stu_name=$row[2];
                        $stu_email=$row[3];
                        $stu_mob=$row[4];
						$uniqe_id=$row[5];
						
						$id=base64_encode($reg_id);
						if($row==Null || $row==0){
						
							echo "<center><p style='text-align:center;color: red;font-size: 16px;'>Transaction Failed. <b><a href='failed-process.php?id='".$id."''>Click here to Pay Registration Fee</a></p>.</center>";
						}
						else{


									$reg_year='2025';	
									$ACode="RISHM0";
									$sql="Select max(Cid) as Cid from registration_form where reg_year='".$reg_year."' AND t_status=1";
									$Results = mysqli_query($conn, $sql);
									$row = mysqli_fetch_row($Results);
									//print_r($sql);exit;
									//$row = mysqlii_fetch_row($GetIdQuery);
									$reg_id=$row[0];
									if($reg_id==Null || $reg_id==0){
										$AppId=$ACode.'1';
										$GenNo=1;
										//echo "here";
									}
									else
									{
										$GenNo=$row[0]+1;
										$AppId=$ACode.$GenNo;
										$Cid=$row[0]+1;
										//echo "1";
									}




							
				
							$InsertTransIdQuery="UPDATE registration_form set reg_id='".$AppId."',Cid='".$GenNo."',t_status=1 where trans_id='".$trans_id."' AND t_status=0";
							// PRINT_R($InsertTransIdQuery);
							// exit;
							$InsertIdQueryResults = mysqli_query($conn, $InsertTransIdQuery );
							if( !$InsertIdQueryResults ) {
								echo "<center>unable to process Your Request.</center>";
							}
							
							else{
								$GetTransIdIdQuery=mysqli_query($conn,"Select trans_id,reg_id,stu_name,stu_email,stu_mob,uniqe_id from registration_form where trans_id='".$trans_id."';");
						// 		print_r($GetTransIdIdQuery);exit;
								$row = mysqli_fetch_row($GetTransIdIdQuery);
								$trans_id=$row[0];
								$reg_id=$row[1];
								$stu_name=$row[2];
								$stu_email=$row[3];
								$stu_mob=$row[4];
								
								$uniqe_id=$row[5];
								
								$id=base64_encode($uniqe_id);
								//$id=base64_encode($reg_id);
								if($row==Null || $row==0){
								
									echo "<center><p style='text-align:center;color: red;font-size: 16px;'>Transaction Failed. <b><a href='failed-process.php?id='".$id."''>Click here to Pay Registration Fee</a></p>.</center>";
								}
								else{	
									?>
									<br><br>
									<div class="input-data">
										<div class="textt" style="font-size: 17px;font-weight: bold;text-align:center;">
											You have registered successfully.<br/><br/>
											Your Registration No is : <?php echo $reg_id; ?><br/><br/>
										    <a class="textt" style="font-size: 20px;font-weight: bold;text-align:center;" href="generate-pdf.php?id=<?php echo $id; ?>">CLICK HERE</a> To download your Admission Form
										</div>
										<br/>
								       
									<?php										
							}
						}
						}
						}
						catch(Exception $e)
					{
						echo "transaction rolled back";
						exit;
					}
					}
					else{
							echo "<center><p style='text-align:center;color: red;font-size: 16px;'>Transaction Failed. <b><a href='failed-process.php?id=".$FTransId."'>Click here to Pay Registration Fee</a></p>.</center>";
					}
				} else {
					echo "Invalid Signature";
				}
				?>
	
 