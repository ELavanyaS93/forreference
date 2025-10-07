	<?php
		include_once('header.php');
						
					 if (isset($_GET['msg'])) {?>
                    <?php @$incorrect = isset($_GET['msg']);if ($incorrect == 'incorrect') {?>
                     
                    <div class="alert alert-danger alert-dismissible">
                        <strong>Username or Password is incorrect</strong>
                        
                    </div>
                    <?php 
					}
					}
				
						?> 
						 <form action="pdf-download.php" method="post" id="admissionForm" enctype="multipart/form-data">
                            <div class="row form-group">
                                <div class="container">
                                <div class="content-inner">
                                     <div class="col-lg-12 col-md-12 col-sm-12 col-12 parents father">
                                        <fieldset>
                                             <legend>Student Login</legend>
                                                <div class="row">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                                        <div class="row">
                                                            <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                                                <label for="reg_id">APPLICATION NUMBER<span class="alert1">*</span></label>
                                                            </div>
                                                            <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                                                <input type="text" name="reg_id" id="reg_id" maxlength="25" class="form-control" placeholder="APPLICATION NUMBER"  required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                                        <div class="row">
                                                            <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                                                <label for="uniqe_id">USER NAME<span class="alert1">*</span></label>
                                                            </div>
                                                            <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                                                <input type="text" name="uniqe_id" id="uniqe_id" maxlength="25" class="form-control" placeholder="USER NAME"  required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                                        <div class="row">
                                                            <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                                                <label for="password">PASSWORD<span class="alert1">*</span></label>
                                                            </div>
                                                            <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                                               <input type="password" name="password" id="password" maxlength="25" class="form-control" placeholder="Password" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <center><button type="submit" name="submit" class="col-4 mr-1 mb-1 btn btn-primary btn-save" style="font-size: 18px;width: 20%;font-size: 14px;padding-left: 0px;padding-right: 0px;font-family:Muli!important">Login</button>
                                            </div>
                                </fieldset>
                            </div>
                            </div>
                     </div>
                     </div>
                    </form>
					
				

