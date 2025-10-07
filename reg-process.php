<?php
include_once('header.php');

?>
<?php
				
				if($_SERVER['REQUEST_METHOD'] === 'POST'){
				 
				 if (isset($_POST['submit']))
					{
						include_once('config.php');
					// if ($_POST){
					
				mysqli_query($conn,'SET character_set_results=utf8');
					// mysqli_query($conn,'SET names=utf8');
					mysqli_query($conn,'SET character_set_client=utf8');
					mysqli_query($conn,'SET character_set_connection=utf8');
					mysqli_query($conn,'SET character_set_results=utf8');
					mysqli_query($conn,'SET collation_connection=utf8_general_ci');
					
				//	print_r($_POST);
				
					//Personal Details
					$stu_name=mysqli_real_escape_string($conn,$_POST['stu_name']);
                    $stu_dob=mysqli_real_escape_string($conn,$_POST['stu_dob']);
                    
                    $stu_gen=mysqli_real_escape_string($conn,$_POST['stu_gen']);
                    $stu_mob=$_POST['stu_mob'];
                    $stu_email=$_POST['stu_email'];
					
					
					$reg_year='2025';
					$ACode='ORF250';
					
					// $uniqid="wer";								
				
				    function RandomStringGenerator($n) 
									{ 
										// Variable which store final string 
										$generated_string = ""; 
										
										// Create a string with the help of 
										// small letters, capital letters and 
										// digits. 
										$domain = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"; 
										
										// Find the lenght of created string 
										$len = strlen($domain); 
										
										// Loop to create random string 
										for ($i = 0; $i < $n; $i++) 
										{ 
											// Generate a random index to pick 
											// characters 
											$index = rand(0, $len - 1); 
											
											// Concatenating the character 
											// in resultant string 
											$generated_string = $generated_string . $domain[$index]; 
										} 
										
										// Return the random generated string 
										return $generated_string; 
									} 

									// Driver code to test above function 
									$n = 7; 
									$uniqe_id = RandomStringGenerator($n);
									// print_r($uniqeId);exit;
				
				try
					{
							
							
				$validatesql="Select * from registration_form where stu_name='".$stu_name."' AND stu_mob='".$stu_mob."' AND `t_status`=1";
						//print_r($validatesql);exit;
						$retval = mysqli_query($conn , $validatesql);
						if (mysqli_num_rows($retval)==0){	
						
				// 			$GetIdQuery=mysqli_query($conn, "Select max(AId) from stb_admission_2022 ");
				// 			$row = mysqli_fetch_row($GetIdQuery);
				// 		//print_r($GetIdQuery);exit;
						
				// 			$AppId=$row[0];
				// 			if($AppId=='Null' || $AppId=='0'){
				// 				 $AppId=1;
				// 				 $ge_no='STB0'.$AppId;
				// 			}
				// 			else
				// 			{
				// 				$AppId=$AppId+1;
				// 				$ge_no='STB0'.$AppId;
				// 			}	
						
							$InsertQuery="INSERT INTO `registration_form`(`reg_id`, `stu_name`, `stu_dob`, `stu_gen`, `stu_mob`, `stu_email`, `trans_id`, `t_status`, `reg_year`,`uniqe_id`) 
																VALUES('0', '".$stu_name."', '".$stu_dob."', '".$stu_gen."', '".$stu_mob."', '".$stu_email."', '".$uniqe_id."', '0', '".$reg_year."','".$uniqe_id."')";
			//  print_r($InsertQuery);
			// 	echo '<pre>';
			// 	print_r($InsertQuery);
				//exit;
				
									$Results = mysqli_query($conn , $InsertQuery);
									
									if( !$Results ) {
										
										mysqli_query($conn,"rollback");
										return mysqli_error($conn);
										echo $Response="Not able to insert data";
									}
									else
									{
									date_default_timezone_set('Asia/Calcutta');
									$datenow = date("d/m/Y h:m:s");
									$transactionDate = str_replace(" ", "%20", $datenow);
									require_once 'transaction-request.php';
									$transactionRequest = new TransactionRequest();
									// Setting all values here
									$transactionRequest->setMode("test");
									$transactionRequest->setLogin(197);
									$transactionRequest->setPassword("Test@123");
									$transactionRequest->setProductId("NSE");
									$transactionRequest->setAmount(500);
									$transactionRequest->setTransactionCurrency("INR");
									$transactionRequest->setTransactionAmount(0);
									$transactionRequest->setReturnUrl("http://localhost/online_reg_28_1/response.php");
									$transactionRequest->setClientCode(006);
									$transactionRequest->setTransactionId($uniqe_id);
									$transactionRequest->setTransactionDate($transactionDate);
									$transactionRequest->setCustomerName($stu_name);
									$transactionRequest->setCustomerEmailId($stu_email);
									$transactionRequest->setCustomerMobile($stu_mob);
									$transactionRequest->setCustomerBillingAddress("STB Admission");
									// $transactionRequest->setStudentClass($admn_class);
									// $transactionRequest->setFatherName($fthr_name);
									$transactionRequest->setCustomerAccount("639827");
									$transactionRequest->setReqHashKey("KEY123657234");
									$url = $transactionRequest->getPGUrl();
								
								
								   
								// print_r($url);exit;
									header("Location: $url");
									echo "<script>location='$url'</script>";
							
								mysqli_query($conn,"commit");
							}
							
						// }
						}	
						else
						{
							
							echo "<script>location='index.php?msg=exists&Name=$stu_name&Mobile=$stu_mob'</script>";
							//exit;
						}
					 
					}
					
					catch(Exception $e)
					{
						echo "transaction rolled back";
						exit;
					}
				
				
					
				}
					}
					?>



				
			</div>
		</div>
		
	</div>
</body>
</html>
