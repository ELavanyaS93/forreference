<?php include_once('header.php');
include_once('config.php');
?>

							<?php
				
								$id=$_GET['id'];
								$uniqe_id=base64_decode($id);
								//exit;
								$reg_year=2025;
								
								try
								{
									//echo "here"3
									mysqli_query("begin");
									$GetIdQuery=mysqli_query($conn,"Select stu_name,stu_email,stu_mob,uniqe_id from registration_form where reg_year='".$reg_year."' AND t_status=0 AND uniqe_id='".$uniqe_id."';");
								// 	print_r($GetIdQuery);
									$row = mysqli_fetch_row($GetIdQuery);
									print_r($row);
									//exit;
									if($row){
										$stu_name=$row[0];
										$stu_email=$row[1];
										$stu_mob=$row[2];
										$uniqe_id=$row[3];
										
										date_default_timezone_set('Asia/Calcutta');
										$datenow = date("d/m/Y h:m:s");
										$transactionDate = str_replace(" ", "%20", $datenow);
										require_once 'transaction-request.php';
										$transactionRequest = new TransactionRequest();
										//Setting all values here
										$transactionRequest->setMode("test");
    									$transactionRequest->setLogin(197);
    									$transactionRequest->setPassword("Test@123");
    									$transactionRequest->setProductId("NSE");
    									$transactionRequest->setAmount(500);
    									$transactionRequest->setTransactionCurrency("INR");
    									$transactionRequest->setTransactionAmount(0);
    									$transactionRequest->setReturnUrl("http://localhost/online_reg_28_1/response.php");
    									$transactionRequest->setClientCode(007);
    									$transactionRequest->setTransactionId($uniqe_id);
    									$transactionRequest->setTransactionDate($transactionDate);
    									$transactionRequest->setCustomerName($stu_name);
    									$transactionRequest->setCustomerEmailId($stu_email);
    									$transactionRequest->setCustomerMobile($stu_mob);
    									$transactionRequest->setCustomerBillingAddress("STB Admission");
    									
    									$transactionRequest->setCustomerAccount("639827");
    									$transactionRequest->setReqHashKey("KEY123657234");
    									$url = $transactionRequest->getPGUrl();
										header("Location: $url");
										//echo "<script>location='$url'</script>";
										mysqli_query($conn, "commit");
									}
									else{

										echo "<script>location='http://localhost/online_reg_28_1'</script>";
									}
									
								}
								catch(Exception $e)
								{
									echo "transaction rolled back";
									exit;
								}
							?>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Advanced Form Example With Validation -->
        </div>
    </section>
