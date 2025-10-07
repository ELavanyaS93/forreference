<?php
include_once('header.php');
include_once('config.php');
?>


<section class="admission-form">
    <div class="container">
        <div class="content-inner">
            <h3>PRE-NURSERY APPLICATION FORM 2025 - 2026</h3>
     <center><a href="https://loretoshimla.org/admission/pre-nursery/student-login.php" target="_blank"><h3 style="color:red;font-size:19px;">If Already Registered Click here for Download the Admission Form</h3> </a></center>
            <form action="reg-process.php" method="post" id="admissionForm" enctype="multipart/form-data">
                <div class="row form-group">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 parents father">
                        <h4 style="color:red;text-align:center;">Admission Instructions</h4>

                    <h5 style="color:blue;text-align:center;font-size:bold;font-size: 20px;"><a href="https://loretoshimla.org/wp-content/uploads/2024/09/Pre-Nur._Admission_Notice.pdf" target="_blank;"> Before Filling the Form Kindly read the General Instructions</a></h5>
                        <fieldset>
                            <legend>Personal Information</legend>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="stu_name">Candidate's Name <span class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <input class="form-control" type="text" id="stu_name" name="stu_name"
                                                placeholder="Please Enter" maxlength="80" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="dob">Date of Birth<span class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <input class="form-control" type="date" id="dobvali" name="dob" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="gender">Gender<span class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <select class="form-control" name="gender" id="gender" required>
                                                <option value="">Please Select</option>
                                                <?php
                                                $genquery = "SELECT `gender_name`, `gdr_id` FROM gender";
                                                $results = mysqli_query($conn, $genquery);
                                                // print_r($results);exit;
                                                foreach ($results as $gen) {
                                                    ?>
                                                <option value="<?php echo $gen["gdr_id"]; ?>"
                                                    <?php if ($gen['gdr_id'] == $gender) { ?> selected="selected"
                                                    <?php } ?>> <?php echo $gen["gender_name"]; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="blood_grp">Blood Group<span class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <select class="form-control" name="blood_grp" id="blood_grp" required>
                                                <option value="">Please Select</option>
                                                <?php
                                                $blgquery = "SELECT `bldgrp`, `bldgrp_id` FROM bloodgroup";
                                                $results = mysqli_query($conn, $blgquery);
                                                // print_r($results);exit;
                                                foreach ($results as $blg) {
                                                    ?>
                                                <option value="<?php echo $blg["bldgrp_id"]; ?>"
                                                    <?php if ($blg['bldgrp_id'] == $blood_grp) { ?> selected="selected"
                                                    <?php } ?>> <?php echo $blg["bldgrp"]; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="religion">Religion<span class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <select class="form-control" name="religion" id="religion" onchange="religionfunction(this)" required>
                                                <option value="">Please Select</option>
                                                <?php
                                                $relquery = "SELECT `rlgn_name`, `rlgn_id` FROM religion";
                                                $results = mysqli_query($conn, $relquery);
                                                // print_r($results);exit;
                                                foreach ($results as $rel) {
                                                    ?>
                                                <option value="<?php echo $rel["rlgn_id"]; ?>"
                                                    <?php if ($rel['rlgn_id'] == $religion) { ?> selected="selected"
                                                    <?php } ?>> <?php echo $rel["rlgn_name"]; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div> 
                                 <div class="col-lg-6 col-md-6 col-sm-12 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="religion_other">If Religion Others <span class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <input class="form-control" type="text" id="religion_other" name="religion_other"
                                                placeholder="Please Enter" maxlength="80" <?php if ($religion==3) {?> disabled <?php }?>>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="category">Category<span class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <select class="form-control" name="category" id="category" onchange="categoryfunction(this)" required>
                                                <option value="">Please Select</option>
                                                <?php
                                                $casquery = "SELECT `caste_name`, `caste_id` FROM caste";
                                                $results = mysqli_query($conn, $casquery);
                                                // print_r($results);exit;
                                                foreach ($results as $cas) {
                                                    ?>
                                                <option value="<?php echo $cas["caste_id"]; ?>"
                                                    <?php if ($cas['caste_id'] == $caste) { ?> selected="selected"
                                                    <?php } ?>> <?php echo $cas["caste_name"]; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                 <div class="col-lg-6 col-md-6 col-sm-12 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="category_other">If Category Others <span class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <input class="form-control" type="text" id="category_other" name="category_other"
                                                placeholder="Please Enter" maxlength="80" <?php if ($category==8) {?> disabled <?php }?>>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="nationality">Nationality<span class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <select class="form-control" name="nationality" id="nationality" required>
                                                <option value="">Please Select</option>
                                                <?php
                                                $natquery = "SELECT `ntlaty_nme`, `ntlaty_id` FROM nationality";
                                                $results = mysqli_query($conn, $natquery);
                                                // print_r($results);exit;
                                                foreach ($results as $nat) {
                                                    ?>
                                                <option value="<?php echo $nat["ntlaty_id"]; ?>"
                                                    <?php if ($nat['ntlaty_id'] == $nationality) { ?>
                                                    selected="selected" <?php } ?>> <?php echo $nat["ntlaty_nme"]; ?>
                                                </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                 <div class="col-lg-6 col-md-6 col-sm-12 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="nation_other">If Nationality Others <span class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <input class="form-control" type="text" id="nation_other" name="nation_other"
                                                placeholder="Please Enter" maxlength="80" <?php if ($nationality==3) {?> disabled <?php }?>>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="mother_tongue">Mother Tongue<span
                                                    class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <select class="form-control" name="mother_tongue" id="mother_tongue"
                                                required>
                                                <option value="">Please Select</option>
                                                <?php
                                                $motquery = "SELECT `mtge_name`, `mtge_id` FROM mothertongue";
                                                $results = mysqli_query($conn, $motquery);
                                                // print_r($results);exit;
                                                foreach ($results as $mot) {
                                                    ?>
                                                <option value="<?php echo $mot["mtge_id"]; ?>"
                                                    <?php if ($mot['mtge_id'] == $mother_tongue) { ?>
                                                    selected="selected" <?php } ?>> <?php echo $mot["mtge_name"]; ?>
                                                </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="distance_school">Distance from School in KM<span
                                                    class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <input class="form-control" type="text" id="distance_school"
                                                name="distance_school" placeholder="Please Enter" maxlength="5"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                                required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="aadhar_no">Student Aadhar Number</label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <input class="form-control" type="text" id="aadhar_no" name="aadhar_no"
                                                placeholder="Please Enter"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                                minlength="12" maxlength="12">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="birth_certno">Birth Certificate Number<span
                                                    class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <input class="form-control" type="text" id="birth_certno"
                                                name="birth_certno" placeholder="Please Enter" maxlength="50" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">

                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                            <label for="birth_certdate">Birth Certificate Date<span
                                                    class="alert1">*</span></label>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                            <input class="form-control" type="date" id="birth_certdate"
                                                name="birth_certdate" placeholder="Please Enter" required>
                                        </div>
                                    </div>
                                </div>
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group">
                                 <div class="row">
                                     <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="single_child">Single Child <span class="alert1">*</span></label>
                                    </div>
                                   <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <select class="form-control" name="single_child" required>
                                            <option value="">Please Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                </div>
                <br>
                <div class="col-md-12">
                    <div class="form-group row">
                        <p style="color: red;font-weight: bold;padding-left: 32px;text-align:center;"><input
                                type="checkbox" id="checkbox1" value="">
                            If
                            Present Address &amp; Permanent Address is Same, Please click
                            the check box after entering Present Address</p>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-lg-6 col-md-6 col-sm-12 col-12 address permanent">
                        <fieldset>
                            <legend>Residential Address</legend>

                            <!--<div class="row">-->
                            <!--    <div class="col-lg-4 col-md-4 col-sm-4 col-12">-->
                            <!--        <label for="r_doorno">Door No <span class="alert1">*</span></label>-->
                            <!--    </div>-->
                            <!--    <div class="col-lg-8 col-md-8 col-sm-8 col-12">-->
                            <!--        <input class="form-control" type="text" id="r_doorno" name="r_doorno"-->
                            <!--            placeholder="Please Enter" required>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <!--<div class="row">-->
                            <!--    <div class="col-lg-4 col-md-4 col-sm-4 col-12">-->
                            <!--        <label for="r_street">Street <span class="alert1">*</span></label>-->
                            <!--    </div>-->
                            <!--    <div class="col-lg-8 col-md-8 col-sm-8 col-12">-->
                            <!--        <input class="form-control" type="text" id="r_street" name="r_street" maxlength="50"-->
                            <!--            placeholder="Please Enter" required>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <!--<div class="row">-->
                            <!--    <div class="col-lg-4 col-md-4 col-sm-4 col-12">-->
                            <!--        <label for="r_village">Village <span class="alert1">*</span></label>-->
                            <!--    </div>-->
                            <!--    <div class="col-lg-8 col-md-8 col-sm-8 col-12">-->
                            <!--        <input class="form-control" type="text" id="r_village" name="r_village"-->
                            <!--            maxlength="50" placeholder="Please Enter" required>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="r_address">Address </label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <textarea class="form-control" type="text" id="r_address" name="r_address"
                                        maxlength="100" placeholder="Please Enter"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="r_taluk">Tehsil <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="r_taluk" name="r_taluk" maxlength="50"
                                        placeholder="Please Enter" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="r_district">District <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="r_district" name="r_district"
                                        maxlength="50" placeholder="Please Enter" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="r_pincode">Pin Code <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="r_pincode" name="r_pincode"
                                        minlength="6" maxlength="6" placeholder="Please Enter"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                        required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="r_state">State <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="r_state" name="r_state" maxlength="50"
                                        placeholder="Please Enter" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="r_country">Country <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="r_country" name="r_country"
                                        maxlength="50" placeholder="Please Enter" required>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-12 address residential">
                        <fieldset>
                            <legend>Permanent Address</legend>
                            <!--<div class="row">-->
                            <!--    <div class="col-lg-4 col-md-4 col-sm-4 col-12">-->
                            <!--        <label for="p_doorno">Door No <span class="alert1">*</span></label>-->
                            <!--    </div>-->
                            <!--    <div class="col-lg-8 col-md-8 col-sm-8 col-12">-->
                            <!--        <input class="form-control" type="text" id="p_doorno" name="p_doorno" maxlength="50"-->
                            <!--            placeholder="Please Enter" required>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <!--<div class="row">-->
                            <!--    <div class="col-lg-4 col-md-4 col-sm-4 col-12">-->
                            <!--        <label for="p_street">Street <span class="alert1">*</span></label>-->
                            <!--    </div>-->
                            <!--    <div class="col-lg-8 col-md-8 col-sm-8 col-12">-->
                            <!--        <input class="form-control" type="text" id="p_street" name="p_street" maxlength="50"-->
                            <!--            placeholder="Please Enter" required>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <!--<div class="row">-->
                            <!--    <div class="col-lg-4 col-md-4 col-sm-4 col-12">-->
                            <!--        <label for="p_village">Village <span class="alert1">*</span></label>-->
                            <!--    </div>-->
                            <!--    <div class="col-lg-8 col-md-8 col-sm-8 col-12">-->
                            <!--        <input class="form-control" type="text" id="p_village" name="p_village"-->
                            <!--            maxlength="50" placeholder="Please Enter" required>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="p_address">Address </label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <textarea class="form-control" type="text" id="p_address" name="p_address"
                                        maxlength="100" placeholder="Please Enter"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="p_taluk">Tehsil <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="p_taluk" name="p_taluk" maxlength="50"
                                        placeholder="Please Enter" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="p_district">District <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="p_district" name="p_district"
                                        maxlength="50" placeholder="Please Enter" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="p_pincode">Pin Code <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="p_pincode" name="p_pincode"
                                        minlength="6" maxlength="6" placeholder="Please Enter"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                        required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="p_state">State <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="p_state" name="p_state" maxlength="50"
                                        placeholder="Please Enter" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="p_country">Country <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="p_country" name="p_country"
                                        maxlength="50" placeholder="Please Enter" required>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                </div>

                <div class="row form-group">
                    <div class="col-lg-6 col-md-6 col-sm-12 col-12 parents father">
                        <fieldset>
                            <legend>Father's Details</legend>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="fa_name">Name <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="fa_name" name="fa_name" maxlength="80"
                                        placeholder="Please Enter" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="fa_income">Annual Income <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="fa_income" name="fa_income"
                                        maxlength="10" placeholder="Please Enter"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                        required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="fa_occu">Occupation <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="fa_occu" name="fa_occu" maxlength="50"
                                        placeholder="Please Enter" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="fa_descript">Descripiton <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <textarea class="form-control" type="text" id="fa_descript" name="fa_descript"
                                        maxlength="100" placeholder="Please Enter" required></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="fa_workplace">Place of Work </label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="fa_workplace" name="fa_workplace"
                                        maxlength="100" placeholder="Please Enter" >
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="fa_offaddres">Office Address </label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <textarea class="form-control" type="text" id="fa_offaddres" name="fa_offaddres"
                                        maxlength="100" placeholder="Please Enter"></textarea>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="fa_offtelephone">Office Telephone Number</label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="fa_offtelephone" name="fa_offtelephone"
                                        maxlength="12" placeholder="Please Enter"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="fa_mobile">Mobile Number <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="fa_mobile" name="fa_mobile"
                                        minlength="10" maxlength="10" placeholder="Please Enter"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                        required>
                                </div>
                            </div>
                            <!--<div class="row">-->
                            <!--    <div class="col-lg-4 col-md-4 col-sm-4 col-12">-->
                            <!--        <label for="fa_alumni">Alumni </label>-->
                            <!--    </div>-->
                            <!--    <div class="col-lg-8 col-md-8 col-sm-8 col-12">-->
                            <!--        <input class="form-control" type="text" id="fa_alumni" name="fa_alumni"-->
                            <!--            maxlength="50" placeholder="Please Enter" >-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="fa_email">Email Id <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="email" id="fa_email" name="fa_email"
                                        maxlength="80" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$"
                                        placeholder="Please Enter" required>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-12 parents mother">
                        <fieldset>
                            <legend>Mother's Details</legend>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="mo_name">Name <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="mo_name" name="mo_name" maxlength="80"
                                        placeholder="Please Enter" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="mo_income">Annual Income </label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="mo_income" name="mo_income"
                                        maxlength="10" placeholder="Please Enter"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                        required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="mo_occu">Occupation <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="mo_occu" name="mo_occu" maxlength="50"
                                        placeholder="Please Enter" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="mo_descp">Descripiton <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <textarea class="form-control" type="text" id="mo_descp" name="mo_descp"
                                        maxlength="100" placeholder="Please Enter"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="mo_workplace">Place of Work</label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="mo_workplace" name="mo_workplace"
                                        maxlength="100" placeholder="Please Enter">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="mo_officeaddre">Office Address</label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <textarea class="form-control" type="text" id="mo_officeaddre" name="mo_officeaddre"
                                        maxlength="100" placeholder="Please Enter"></textarea>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="mo_offtele">Office Telephone Number</label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="mo_offtele" name="mo_offtele"
                                        maxlength="12" placeholder="Please Enter"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="mo_mobile">Mobile Number <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="mo_mobile" name="mo_mobile"
                                        minlength="10" maxlength="10" placeholder="Please Enter"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                        required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="mo_alumni">Is the Mother Alumni? </label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="text" id="mo_alumni" name="mo_alumni"
                                        maxlength="50" placeholder="Please Enter">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                    <label for="mo_email">Email Id <span class="alert1">*</span></label>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                    <input class="form-control" type="email" id="mo_email" name="mo_email"
                                        maxlength="80" placeholder="Please Enter">
                                </div>
                            </div>
                        </fieldset>
                    </div>

                </div>
                <br>
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <fieldset>
                        <legend>Medical Details of the Child</legend>
                        <div class="row form-group">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12 marks pg">

                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="me_height">Height (in cm) </label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input class="form-control" type="text" id="me_height" name="me_height"
                                            placeholder="Please Enter"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                            maxlength="5">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="me_disease">Suffering from any Chronic Disease</label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input class="form-control" type="text" id="me_disease" name="me_disease"
                                            placeholder="Please Enter">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="me_details">Details</label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input class="form-control" type="text" id="me_details" name="me_details"
                                            placeholder="Please Enter">
                                    </div>
                                </div>

                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 col-12 marks pg">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="me_weight">Weight (in kg)</label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input class="form-control" type="text" id="me_weight" name="me_weight"
                                            placeholder="Please Enter"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                            maxlength="5">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="me_allergy">Allergy/Medical Description(if Any)</label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input class="form-control" type="text" id="me_allergy" name="me_allergy"
                                            placeholder="Please Enter">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="me_eyesight">Eye sight(R) (L)</label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input class="form-control" type="text" id="me_eyesight" name="me_eyesight"
                                            placeholder="Please Enter">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </div>

                <br>
                <div class="col-md-12">
                    <div class="form-group row">
                        <p style="color: red;font-weight: bold;text-align:center;">
                            Siblings (Not Cousins) Studying in Loreto Convent, Tara Hall, Shimla</p>
                    </div>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-12 marks pg">
                    <fieldset>
                        <legend>Siblings Status</legend>

                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-4 col-12">
                                <label for="sibling_status">Sibling Status <span class="alert1">*</span></label>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <select class="form-control" name="sibling_status" onchange="choosesibfunction(this)"
                                    required>
                                    <option value="">Please Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                        </div>
                        <div class="row" id="sib1" style="display:none;">
                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <label for="sib_sno1">Sibling SNO - I <span class="alert1">*</span></label>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <!--<input class="form-control" type="text" id="sib_sno1" name="sib_sno1" maxlength="10"-->
                                <!--    placeholder="">-->
                            </div>

                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <label for="sib_name1">Sibling Name I <span class="alert1">*</span></label>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <input class="form-control" style="text-transform: uppercase;" type="text" id="sib_name1" name="sib_name1" maxlength="50"
                                    placeholder="Please Enter" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32" >
                            </div>

                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <label for="sib_class1">Sibling Class/School I <span class="alert1">*</span></label>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <input class="form-control" style="text-transform: uppercase;" type="text" id="sib_class1" name="sib_class1"
                                    placeholder="Please Enter">
                            </div>

                        </div>
                        <div class="row" id="sib2" style="display:none;">
                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <label for="sib_sno2">Sibling SNO - II</label>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <!--<input class="form-control" type="text" id="sib_sno2" name="sib_sno2" maxlength="10"-->
                                <!--    placeholder="">-->
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <label for="sib_name2">Sibling Name II</label>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <input class="form-control" style="text-transform: uppercase;" type="text" id="sib_name2" name="sib_name2" maxlength="50"
                                    placeholder="Please Enter" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || event.charCode == 32">
                            </div>


                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <label for="sib_class2">Sibling Class/School II</label>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-3 col-12">
                                <input class="form-control" style="text-transform: uppercase;" type="text" id="sib_class2" name="sib_class2"
                                    placeholder="Please Enter">
                            </div>
                        </div>
                    </fieldset>
                </div>



                <div class="col-lg-12 col-md-12 col-sm-12 col-12 school form-group">
                    <fieldset>
                        <legend>Other Information</legend>
                        <p style="color:red;font-weight:bold;">NOTE:  Allowed size is 1MB and Allowed formate is Images Only</p>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="stu_photo">Upload Candidate Photo <span class="alert1">*</span></label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input type="file" id="stu_photo" name="stu_photo" accept="image/*" required>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="group_photo">Upload Family Group Photo <span
                                                class="alert1">*</span></label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input type="file" id="group_photo" name="group_photo" accept="image/*"
                                            required>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="parent_status">Parent Status <span class="alert1">*</span></label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input class="form-control" type="text" id="parent_status" name="parent_status"
                                            maxlength="80" placeholder="Example(Together)" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--<div class="row">-->
                        <!--    <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">-->
                        <!--        <div class="row">-->
                        <!--            <div class="col-lg-4 col-md-4 col-sm-4 col-12">-->
                        <!--                <label for="extra_curric">Extra Curricular Activities <span-->
                        <!--                        class="alert1">*</span></label>-->
                        <!--            </div>-->
                        <!--            <div class="col-lg-8 col-md-8 col-sm-8 col-12">-->
                        <!--                <select class="form-control" name="extra_curric" id="extra_curric" required>-->
                        <!--                    <option value="">Please Select</option>-->
                        <!--                    <option value="nss">NSS</option>-->
                        <!--                    <option value="ncc">NCC</option>-->
                        <!--                    <option value="sports">Sports</option>-->
                        <!--                    <option value="others">others</option>-->
                        <!--                </select>-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="reason_seek">Reason For Seeking Admission to this School <span
                                                class="alert1">*</span></label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <textarea class="form-control" type="text" id="reason_seek" name="reason_seek"
                                            placeholder="Please Enter"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </div>
                
                  <div class="col-lg-12 col-md-12 col-sm-12 col-12 school form-group">
                    <fieldset>
                        <legend>Upload Document</legend>
                        <p style="color:red;font-weight:bold;">NOTE:  Allowed size is 1MB and Allowed formate are Images & PDF</p>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="birth_cert">Upload Birth Certificate <span class="alert1">*</span></label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input type="file" id="birth_cert" name="birth_cert" accept="image,pdf/*" required>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <span style="color:green">==> For Upload Address proof! Aadhaar card,Voter’s Identity Card, Passport, Sale deed/Rent Agreement.</span>
                        <br>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="address_proof">Upload Address proof <span
                                                class="alert1">*</span></label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input type="file" id="address_proof" name="address_proof" accept="image,pdf/*"
                                            required>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="income_proof">Upload Income proof(Income Certificate/Copy of ITR/Form16)<span
                                                class="alert1">*</span></label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input type="file" id="income_proof" name="income_proof" accept="image,pdf/*"
                                            required>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-12">
                                        <label for="categ_certi">Category Certificate(If Any) </label>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-12">
                                        <input type="file" id="categ_certi" name="categ_certi" accept="image,pdf/*">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </fieldset>
                </div>

                <!--<div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">-->
                <!--    <h5>Declaration</h5>-->
                <!--    <span class="dec_accept">-->
                <!--        <input type="checkbox" id="declaration" name="declaration" value="Declaration">-->
                <!--        <label for="declaration"> All the particulars given above are true to best of-->
                <!--            our-->
                <!--            knowledge. We agree to abide by the rules and regulations of the-->
                <!--            college.</label>-->
                <!--    </span>-->
                <!--</div>-->

                <div class="col-lg-12 col-md-12 col-sm-12 col-12 form-group">
                </div>

                <div class="button-form">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="row">
                            <div class="button-content">
                                <button type="Submit" name="Submit">SUBMIT</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.15.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.15.0/additional-methods.min.js"></script>
<script src="public/validation/js/jquery.validate.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(function() {
    $('#admissionForm').validate({

        ignore: [],
        errorPlacement: function() {},
        SubmitHandler: function() {
            //alert('Successfully saved!');
            return true;
        },
        invalidHandler: function(form, validator) {
            var errors = validator.numberOfInvalids();

            if (errors) {
                $("#error-message").show().text("You have missed field(s) empty");

            } else {
                $("#error-message").hide();
            }

        },

    });
});

// Permanent Address to Residential Address
$("#checkbox1").change(function() {
    var address = $("#r_address").val(); // Get the value for address
    var taluk = $("#r_taluk").val(); // Get the value for taluk
    var district = $("#r_district").val(); // Get the value for district
    var pincode = $("#r_pincode").val(); // Get the value for pincode
    var state = $("#r_state").val(); // Get the value for state
    var country = $("#r_country").val(); // Get the value for country

    if ($(this).prop('checked') == true) {
        // Copy the values to the permanent address fields
        $("#p_address").val(address);
        $("#p_taluk").val(taluk);
        $("#p_district").val(district);
        $("#p_pincode").val(pincode);
        $("#p_state").val(state);
        $("#p_country").val(country);
    } else {
        // Clear the permanent address fields if unchecked
        $("#p_address").val('');
        $("#p_taluk").val('');
        $("#p_district").val('');
        $("#p_pincode").val('');
        $("#p_state").val('');
        $("#p_country").val('');
    }
});



//Student Photo

$("#stu_photo").change(function() {
    var fileExtension = ['png', 'jpg'];
    if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
        Swal.fire({
            title: "Suitable files are " + fileExtension.join(', '),
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })
        $(this).val('');
    }
});

$('#stu_photo').bind('change', function() {
    var maxSizeKB = 1024;
    var maxSize = maxSizeKB * 1024;

    if (this.files[0].size > maxSize) {
        $(this).val("");
        Swal.fire({
            title: `Allowed file size is 1MB`,
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })

        return false;
    }
});

//Group Photo

$("#group_photo").change(function() {
    var fileExtension = ['png', 'jpg'];
    if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
        Swal.fire({
            title: "Suitable files are " + fileExtension.join(', '),
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })
        $(this).val('');
    }
});

$('#group_photo').bind('change', function() {
    var maxSizeKB = 1024;
    var maxSize = maxSizeKB * 1024;

    if (this.files[0].size > maxSize) {
        $(this).val("");
        Swal.fire({
            title: `Allowed file size is 1MB`,
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })

        return false;
    }
});

//Birth Certificate

$("#birth_cert").change(function() {
    var fileExtension = ['png', 'jpg', 'pdf'];
    if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
        Swal.fire({
            title: "Suitable files are " + fileExtension.join(', '),
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })
        $(this).val('');
    }
});

$('#birth_cert').bind('change', function() {
    var maxSizeKB = 1024;
    var maxSize = maxSizeKB * 1024;

    if (this.files[0].size > maxSize) {
        $(this).val("");
        Swal.fire({
            title: `Allowed file size is 1MB`,
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })

        return false;
    }
});

//Income Proof

$("#income_proof").change(function() {
    var fileExtension = ['png', 'jpg', 'pdf'];
    if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
        Swal.fire({
            title: "Suitable files are " + fileExtension.join(', '),
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })
        $(this).val('');
    }
});

$('#income_proof').bind('change', function() {
    var maxSizeKB = 1024;
    var maxSize = maxSizeKB * 1024;

    if (this.files[0].size > maxSize) {
        $(this).val("");
        Swal.fire({
            title: `Allowed file size is 1MB`,
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })

        return false;
    }
});

//Birth Certificate

$("#address_proof").change(function() {
    var fileExtension = ['png', 'jpg', 'pdf'];
    if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
        Swal.fire({
            title: "Suitable files are " + fileExtension.join(', '),
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })
        $(this).val('');
    }
});

$('#address_proof').bind('change', function() {
    var maxSizeKB = 1024;
    var maxSize = maxSizeKB * 1024;

    if (this.files[0].size > maxSize) {
        $(this).val("");
        Swal.fire({
            title: `Allowed file size is 1MB`,
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })

        return false;
    }
});

//Category Certificate

$("#categ_certi").change(function() {
    var fileExtension = ['png', 'jpg', 'pdf'];
    if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
        Swal.fire({
            title: "Suitable files are " + fileExtension.join(', '),
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })
        $(this).val('');
    }
});

$('#categ_certi').bind('change', function() {
    var maxSizeKB = 1024;
    var maxSize = maxSizeKB * 1024;

    if (this.files[0].size > maxSize) {
        $(this).val("");
        Swal.fire({
            title: `Allowed file size is 1MB`,
            icon: "warning",
            confirmButtonText: 'Ok',
            dangerMode: true,
        })

        return false;
    }
});

//Sibling Status

function choosesibfunction(val) {
    choosesib = val.value;
    if (choosesib == 'Yes') {

        $('#sib1').show();
        $('#sib1').css("display", "visible");
        $('#sib1').prop('required', true);

        $('#sib2').show();
        $('#sib2').css("display", "visible");
        $('#sib2').prop('required', false);
    } else {

        $('#sib1').hide();
        $('#sib1').css("display", "none");
        $('#sib1').prop('required', false);

        $('#sib2').hide();
        $('#sib2').css("display", "none");
        $('#sib2').prop('required', false);
    }
}

// Religion Others
$(function() {
            $("#religion").change(function() {
                if ($(this).val() == 3) {
                    $("#religion_other").removeAttr("disabled");
					$("#religion_other").focus();
					$('#religion_other').prop('required',true);
                } else {
                    $("#religion_other").attr("disabled", "disabled");
					$('#religion_other').prop('required',false);
					document.getElementById("religion_other").value = "";
                }
            });
        });
        
//  Category Others       
        
$(function() {
    $("#category").change(function() {
        if ($(this).val() == 8) {
            $("#category_other").removeAttr("disabled");
			$("#category_other").focus();
			$('#category_other').prop('required',true);
        } else {
            $("#category_other").attr("disabled", "disabled");
			$('#category_other').prop('required',false);
			document.getElementById("category_other").value = "";
        }
    });
});

//Nationality Others
$(function() {
    $("#nationality").change(function() {
        if ($(this).val() == 3) {
            $("#nation_other").removeAttr("disabled");
			$("#nation_other").focus();
			$('#nation_other').prop('required',true);
        } else {
            $("#nation_other").attr("disabled", "disabled");
			$('#nation_other').prop('required',false);
			document.getElementById("nation_other").value = "";
        }
    });
});
	
//DOB LIMIT :
$(document).ready(function(){
    // Setting the min and max date in YYYY-MM-DD format
    var minDate = '2021-04-01';
    var maxDate = '2022-03-31';

    // Apply the min and max attributes to the date input
    $('#dobvali').attr('min', minDate);
    $('#dobvali').attr('max', maxDate);

    // Add validation for the date input
    $('#dobvali').change(function(){
        var dob = $(this).val();

        // Ensure the selected date is within the range
        if(dob < minDate || dob > maxDate) {
            alert('Please enter a date between 01-04-2021 and 31-03-2022');
            $(this).val(''); // Clear the invalid date
        }
    });
});


</script>
</body>

</html>