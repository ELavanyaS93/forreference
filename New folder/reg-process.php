<?php
include_once('header.php');
include('config.php');
?>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    if (isset($_POST['Submit'])) {
        // echo "here";
        // exit;

        // print_r($_POST);
        //Personal Details
        $stu_name = mysqli_real_escape_string($conn, $_POST['stu_name']);
        $dob = $_POST['dob'];
        $blood_grp = mysqli_real_escape_string($conn, $_POST['blood_grp']);
        $religion = mysqli_real_escape_string($conn, $_POST['religion']);
        if($religion=="3"){
			$religion_other=mysqli_real_escape_string($conn,$_POST['religion_other']);
			}
			else{
				$religion_other='NA';
			}
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        if($category=="8"){
			$category_other=mysqli_real_escape_string($conn,$_POST['category_other']);
			}
			else{
				$category_other='NA';
			}
        $nationality = mysqli_real_escape_string($conn, $_POST['nationality']);
        if($nationality=="3"){
			$nation_other=mysqli_real_escape_string($conn,$_POST['nation_other']);
			}
			else{
				$nation_other='NA';
			}
        $mother_tongue = mysqli_real_escape_string($conn, $_POST['mother_tongue']);
        $distance_school = mysqli_real_escape_string($conn, $_POST['distance_school']);
        $aadhar_no = mysqli_real_escape_string($conn, $_POST['aadhar_no']);
        $birth_certno = mysqli_real_escape_string($conn, $_POST['birth_certno']);
        $birth_certdate = mysqli_real_escape_string($conn, $_POST['birth_certdate']);
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        //Residential Address
        $r_doorno = mysqli_real_escape_string($conn, $_POST['r_doorno']);
        $r_street = mysqli_real_escape_string($conn, $_POST['r_street']);
        $r_village = mysqli_real_escape_string($conn, $_POST['r_village']);
        $r_taluk = mysqli_real_escape_string($conn, $_POST['r_taluk']);
        $r_district = mysqli_real_escape_string($conn, $_POST['r_district']);
        $r_pincode = mysqli_real_escape_string($conn, $_POST['r_pincode']);
        $r_state = mysqli_real_escape_string($conn, $_POST['r_state']);
        $r_country = mysqli_real_escape_string($conn, $_POST['r_country']);
        $r_address = mysqli_real_escape_string($conn, $_POST['r_address']);

        //Permanent Address
        $p_doorno = mysqli_real_escape_string($conn, $_POST['p_doorno']);
        $p_street = mysqli_real_escape_string($conn, $_POST['p_street']);
        $p_village = mysqli_real_escape_string($conn, $_POST['p_village']);
        $p_taluk = mysqli_real_escape_string($conn, $_POST['p_taluk']);
        $p_district = mysqli_real_escape_string($conn, $_POST['p_district']);
        $p_pincode = mysqli_real_escape_string($conn, $_POST['p_pincode']);
        $p_state = mysqli_real_escape_string($conn, $_POST['p_state']);
        $p_country = mysqli_real_escape_string($conn, $_POST['p_country']);
        $p_address = mysqli_real_escape_string($conn, $_POST['p_address']);

        //Father Details
        $fa_name = mysqli_real_escape_string($conn, $_POST['fa_name']);
        $fa_income = mysqli_real_escape_string($conn, $_POST['fa_income']);
        $fa_occu = mysqli_real_escape_string($conn, $_POST['fa_occu']);
        $fa_descript = mysqli_real_escape_string($conn, $_POST['fa_descript']);
        $fa_workplace = mysqli_real_escape_string($conn, $_POST['fa_workplace']);
        $fa_offaddres = mysqli_real_escape_string($conn, $_POST['fa_offaddres']);
        $fa_offtelephone = mysqli_real_escape_string($conn, $_POST['fa_offtelephone']);
        $fa_mobile = mysqli_real_escape_string($conn, $_POST['fa_mobile']);
        $fa_alumni = mysqli_real_escape_string($conn, $_POST['fa_alumni']);
        $fa_email = mysqli_real_escape_string($conn, $_POST['fa_email']);

        //Mother Details
        $mo_name = mysqli_real_escape_string($conn, $_POST['mo_name']);
        $mo_income = mysqli_real_escape_string($conn, $_POST['mo_income']);
        $mo_occu = mysqli_real_escape_string($conn, $_POST['mo_occu']);
        $mo_descp = mysqli_real_escape_string($conn, $_POST['mo_descp']);
        $mo_workplace = mysqli_real_escape_string($conn, $_POST['mo_workplace']);
        $mo_officeaddre = mysqli_real_escape_string($conn, $_POST['mo_officeaddre']);
        $mo_offtele = mysqli_real_escape_string($conn, $_POST['mo_offtele']);
        $mo_mobile = mysqli_real_escape_string($conn, $_POST['mo_mobile']);
        $mo_alumni = mysqli_real_escape_string($conn, $_POST['mo_alumni']);
        $mo_email = mysqli_real_escape_string($conn, $_POST['mo_email']);


        $parent_status = mysqli_real_escape_string($conn, $_POST['parent_status']);

        //Medical Details
        $me_height = mysqli_real_escape_string($conn, $_POST['me_height']);
        $me_weight = mysqli_real_escape_string($conn, $_POST['me_weight']);
        $me_disease = mysqli_real_escape_string($conn, $_POST['me_disease']);
        $me_allergy = mysqli_real_escape_string($conn, $_POST['me_allergy']);
        $me_details = mysqli_real_escape_string($conn, $_POST['me_details']);
        $me_eyesight = mysqli_real_escape_string($conn, $_POST['me_eyesight']);

        //siblings
        $single_child = mysqli_real_escape_string($conn, $_POST['single_child']);
        $sibling_status = mysqli_real_escape_string($conn, $_POST['sibling_status']);
        if ($sibling_status == "Yes") {
            $sib_sno1 = mysqli_real_escape_string($conn, $_POST['sib_sno1']);
            $sib_name1 = mysqli_real_escape_string($conn, $_POST['sib_name1']);
            $sib_class1 = mysqli_real_escape_string($conn, $_POST['sib_class1']);
            $sib_sno2 = mysqli_real_escape_string($conn, $_POST['sib_sno2']);
            $sib_name2 = mysqli_real_escape_string($conn, $_POST['sib_name2']);
            $sib_class2 = mysqli_real_escape_string($conn, $_POST['sib_class2']);
        } else {
            $sib_sno1 = '-';
            $sib_name1 = '-';
            $sib_class1 = '-';
            $sib_sno2 = '-';
            $sib_name2 = '-';
            $sib_class2 = '-';
        }


        //Other Details
        $extra_curric = mysqli_real_escape_string($conn, $_POST['extra_curric']);
        $reason_seek = mysqli_real_escape_string($conn, $_POST['reason_seek']);

        //Student Photo
        $stu_photo = uniqid('P-', true)
            . '.' . strtolower(pathinfo($_FILES['stu_photo']['name'], PATHINFO_EXTENSION));
        move_uploaded_file($_FILES['stu_photo']['tmp_name'], 'public/uploads/2025/studentphoto/' . $stu_photo);

        //Group Photo
        $group_photo = uniqid('P-', true)
            . '.' . strtolower(pathinfo($_FILES['group_photo']['name'], PATHINFO_EXTENSION));
        move_uploaded_file($_FILES['group_photo']['tmp_name'], 'public/uploads/2025/groupphoto/' . $group_photo);
        
        //Birth Certificate
        $birth_cert = uniqid('P-', true)
            . '.' . strtolower(pathinfo($_FILES['birth_cert']['name'], PATHINFO_EXTENSION));
        move_uploaded_file($_FILES['birth_cert']['tmp_name'], 'public/uploads/2025/birthcertificate/' . $birth_cert);
        
        //Address Proof
        $address_proof = uniqid('P-', true)
            . '.' . strtolower(pathinfo($_FILES['address_proof']['name'], PATHINFO_EXTENSION));
        move_uploaded_file($_FILES['address_proof']['tmp_name'], 'public/uploads/2025/addressproof/' . $address_proof);
        
        //Income Proof
        $income_proof = uniqid('P-', true)
            . '.' . strtolower(pathinfo($_FILES['income_proof']['name'], PATHINFO_EXTENSION));
        move_uploaded_file($_FILES['income_proof']['tmp_name'], 'public/uploads/2025/incomeproof/' . $income_proof);
        
        //Category Certificate
        $categ_certi = uniqid('P-', true)
            . '.' . strtolower(pathinfo($_FILES['categ_certi']['name'], PATHINFO_EXTENSION));
        move_uploaded_file($_FILES['categ_certi']['tmp_name'], 'public/uploads/2025/categorycertificate/' . $categ_certi);

        $reg_year = '2025';

        //Username & Tranx
        function RandomStringGenerator($n)
        {
            $generated_string = ""; // Variable which store final string  
            $domain = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"; // Create a string with the help of small letters, capital letters and digits.
            $len = strlen($domain); // Find the lenght of created string 
            for ($i = 0; $i < $n; $i++) { // Loop to create random string 
                $index = rand(0, $len - 1); // Generate a random index to pick characters 
                $generated_string = $generated_string . $domain[$index]; // Concatenating the character in resultant string 

            }
            return $generated_string; // Return the random generated string 
        }
        $n = 7; // Driver code to test above function 
        $uniqe_id = RandomStringGenerator($n);
        // print_r($uniqeId);exit;

        //Password
        function RandomStringGenerator1($n)
        {
            $generated_string = ""; // Variable which store final string  
            $domain = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"; // Create a string with the help of small letters, capital letters and digits.
            $len = strlen($domain); // Find the lenght of created string 
            for ($i = 0; $i < $n; $i++) { // Loop to create random string 
                $index = rand(0, $len - 1); // Generate a random index to pick characters 
                $generated_string = $generated_string . $domain[$index]; // Concatenating the character in resultant string 

            }
            return $generated_string; // Return the random generated string 
        }
        $n = 8; // Driver code to test above function 
        $password = RandomStringGenerator1($n);
        // print_r($uniqeId);exit;

        try {

            $validatesql = "SELECT * FROM pre_nursery_admission_2025 WHERE stu_name='" . $stu_name . "' AND fa_mobile='" . $fa_mobile . "' AND `t_status`=1";
            $retval = mysqli_query($conn, $validatesql);
            if (mysqli_num_rows($retval) == 0) {

                $InsertQuery = "INSERT INTO `pre_nursery_admission_2025`(`reg_id`, `stu_name`, `dob`, `blood_grp`, `religion`, `category`, `nationality`, `mother_tongue`, `distance_school`, `aadhar_no`, `birth_certno`, `birth_certdate`, `r_doorno`, `r_street`, `r_village`, `r_taluk`, `r_district`, `r_pincode`, `r_state`, `r_country`, `p_doorno`, `p_street`, `p_village`, `p_taluk`, `p_district`, `p_pincode`, `p_state`, `p_country`, `fa_name`, `fa_income`, `fa_occu`, `fa_descript`, `fa_workplace`, `fa_offaddres`, `fa_offtelephone`, `fa_mobile`, `fa_alumni`, `fa_email`, `mo_name`, `mo_income`, `mo_occu`, `mo_descp`, `mo_workplace`, `mo_officeaddre`, `mo_offtele`, `mo_mobile`, `mo_alumni`, `mo_email`, `single_child`, `sib_sno1`, `sib_name1`, `sib_class1`, `sib_sno2`, `sib_name2`, `sib_class2`, `extra_curric`, `stu_photo`, `reason_seek`, `reg_year`,`parent_status`,`gender`,`uniqe_id`,`trans_id`,`t_status`,`me_height`,`me_weight`,`me_disease`,`me_allergy`,`me_details`,`me_eyesight`,`group_photo`,`password`,`religion_other`,`category_other`,`birth_cert`,`address_proof`,`income_proof`,`categ_certi`,`r_address`,`p_address`,`nation_other`,`sibling_status`) 
																VALUES('0','" . $stu_name . "','" . $dob . "','" . $blood_grp . "','" . $religion . "','" . $category . "','" . $nationality . "','" . $mother_tongue . "','" . $distance_school . "','" . $aadhar_no . "','" . $birth_certno . "','" . $birth_certdate . "','" . $r_doorno . "','" . $r_street . "','" . $r_village . "','" . $r_taluk . "','" . $r_district . "','" . $r_pincode . "','" . $r_state . "','" . $r_country . "','" . $p_doorno . "','" . $p_street . "','" . $p_village . "','" . $p_taluk . "','" . $p_district . "','" . $p_pincode . "','" . $p_state . "','" . $p_country . "','" . $fa_name . "','" . $fa_income . "','" . $fa_occu . "','" . $fa_descript . "','" . $fa_workplace . "','" . $fa_offaddres . "','" . $fa_offtelephone . "','" . $fa_mobile . "','" . $fa_alumni . "','" . $fa_email . "','" . $mo_name . "','" . $mo_income . "','" . $mo_occu . "','" . $mo_descp . "','" . $mo_workplace . "','" . $mo_officeaddre . "','" . $mo_offtele . "','" . $mo_mobile . "','" . $mo_alumni . "','" . $mo_email . "','" . $single_child . "','" . $sib_sno1 . "','" . $sib_name1 . "','" . $sib_class1 . "','" . $sib_sno2 . "','" . $sib_name2 . "','" . $sib_class2 . "','" . $extra_curric . "','" . $stu_photo . "','" . $reason_seek . "','" . $reg_year . "','" . $parent_status . "','" . $gender . "','" . $uniqe_id . "','" . $uniqe_id . "','0','" . $me_height . "','" . $me_weight . "','" . $me_disease . "','" . $me_allergy . "','" . $me_details . "','" . $me_eyesight . "','" . $group_photo . "','" . $password . "','" . $religion_other . "','" . $category_other . "','" . $birth_cert . "','" . $address_proof . "','" . $income_proof . "','" . $categ_certi . "','" . $r_address . "','" . $p_address . "','" . $nation_other . "','" . $sibling_status . "')";
                //print_r($InsertQuery);
                $Results = mysqli_query($conn, $InsertQuery);
                if (!$Results) {
                    mysqli_query($conn, "rollback");
                    return mysqli_error($conn);
                    echo $Response = "Not able to insert data";
                } else {
                    
                    echo "<script>location='https://loretoshimla.org/admission/pre-nursery/index_atom.php?email=$fa_email&mobile=$fa_mobile&unique_id=$uniqe_id'</script>";
                }


            } else {

                echo "<script>location='index.php?msg=registered already'</script>";
                //exit;
            }
        } catch (Exception $e) {
            echo "transaction rolled back";
            exit;
        }


    }
}
?>




</div>
</div>
<div class="copyright">
    <p style="text-align:center;">©
        <?php echo date('Y') ?> Online Admission Registration. All rights reserved | Design by <a href="">Boscosofttech
    </p>
</div>
</div>
</body>

</html>