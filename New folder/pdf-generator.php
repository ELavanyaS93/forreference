<?php
require_once('public/mpdf/vendor/autoload.php');
$mpdf = new \Mpdf\Mpdf();
$id = $_GET['id'];
$ids = base64_decode($id);
//print_r($ids);exit;
// To connect DB
$dbhost = 'localhost';
$dbuser = 'loretoshimla_loretoadmissiononli';
$dbpass = 'YoNEASD0Ggik';
$dbname = 'loretoshimla_admissionOnlinelore';
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
if (!$conn) {
    echo"ds";exit;
    die('Could not connect: ' . mysqli_error());
}

$Query = mysqli_query($conn, "SELECT  cat.reg_id,cat.stu_name,
 cat.dob ,
 cat.blood_grp,
 blg.bldgrp, 
 cat.religion,
 rel.rlgn_name,
 cat.category,
 cas.caste_name,
 cat.nationality,
 nat.ntlaty_nme,
 cat.mother_tongue,
 mot.mtge_name,
 cat.distance_school,
 cat.aadhar_no,
 cat.birth_certno,
 cat.birth_certdate,
 cat.r_doorno,
 cat.r_street,
 cat.r_village,
 cat.r_taluk,
 cat.r_district,
 cat.r_pincode,
 cat.r_state,
 cat.r_country,
 cat.p_doorno,
 cat.p_street,
 cat.p_village,
 cat.p_taluk,
 cat.p_district,
 cat.p_pincode,
 cat.p_state,
 cat.p_country,
 cat.fa_name,
 cat.fa_income,
 cat.fa_occu,
 cat.fa_descript,
 cat.fa_workplace,
 cat.fa_offaddres,
 cat.fa_offtelephone,
 cat.fa_mobile,
 cat.fa_alumni,
 cat.fa_email,
 cat.mo_name,
 cat.mo_income,
 cat.mo_occu,
 cat.mo_descp,
 cat.mo_workplace,
 cat.mo_officeaddre,
 cat.mo_offtele,
 cat.mo_mobile,
 cat.mo_alumni,
 cat.mo_email,
 cat.single_child,
 cat.sib_sno1,
 cat.sib_name1,
 cat.sib_class1,
 cat.sib_sno2,
 cat.sib_name2,
 cat.sib_class2,
 cat.extra_curric,
 cat.stu_photo,
 cat.reason_seek,
 cat.reg_year,
 cat.reg_date,
 cat.parent_status,
 cat.gender,
 gen.gender_name,
 cat.me_height,
 cat.me_weight,
 cat.me_disease,
 cat.me_allergy,
 cat.me_details,
 cat.me_eyesight,
 cat.group_photo,
 cat.pay_id,
 cat.amount,
 cat.pay_date,
 cat.password,
 cat.uniqe_id,
 cat.age,
 cat.religion_other,
 cat.category_other,
 cat.r_address,
 cat.p_address,
 cat.nation_other,
 cat.sibling_status
 from pre_nursery_admission_2025 AS cat LEFT JOIN gender AS gen ON gen.gdr_id=cat.gender LEFT JOIN bloodgroup AS blg ON blg.bldgrp_id=cat.blood_grp LEFT JOIN religion AS rel ON rel.rlgn_id=cat.religion LEFT JOIN caste AS cas ON cas.caste_id=cat.category LEFT JOIN nationality AS nat ON nat.ntlaty_id=cat.nationality LEFT JOIN mothertongue AS mot ON mot.mtge_id=cat.mother_tongue where reg_id='" . $ids . "'");
//print_r($Query);exit;
$rows = mysqli_fetch_row($Query);
if ($rows == Null || $rows == 0) {
	echo "<p style='text-align:center;color:#000;'>No details available for this Id <a href='index.php'>Click Back to Register</a></p>";
} else {

	$reg_id = $rows[0];
	$stu_name = $rows[1];
	$dob = date("d-m-Y", strtotime($rows[2]));
	$bldgrp = $rows[4];
	$rlgn_name = $rows[6];
	$caste_name = $rows[8];
	$ntlaty_nme = $rows[10];
	$mtge_name = $rows[12];
	$distance_school = $rows[13];
	$aadhar_no = $rows[14];
	$birth_certno = $rows[15];
	$birth_certdate = $rows[16];
	$r_doorno = $rows[17];
	$r_street = $rows[18];
	$r_village = $rows[19];
	$r_taluk = $rows[20];
	$r_district = $rows[21];
	$r_pincode = $rows[22];
	$r_state = $rows[23];
	$r_country = $rows[24];
	$p_doorno = $rows[25];
	$p_street = $rows[26];
	$p_village = $rows[27];
	$p_taluk = $rows[28];
	$p_district = $rows[29];
	$p_pincode = $rows[30];
	$p_state = $rows[31];
	$p_country = $rows[32];
	$fa_name = $rows[33];
	$fa_income = $rows[34];
	$fa_occu = $rows[35];
	$fa_descript = $rows[36];
	$fa_workplace = $rows[37];
	$fa_offaddres = $rows[38];
	$fa_offtelephone = $rows[39];
	$fa_mobile = $rows[40];
	$fa_alumni = $rows[41];
	$fa_email = $rows[42];
	$mo_name = $rows[43];
	$mo_income = $rows[44];
	$mo_occu = $rows[45];
	$mo_descp = $rows[46];
	$mo_workplace = $rows[47];
	$mo_officeaddre = $rows[48];
	$mo_offtele = $rows[49];
	$mo_mobile = $rows[50];
	$mo_alumni = $rows[51];
	$mo_email = $rows[52];
	$single_child = $rows[53];
	$sib_sno1 = $rows[54];
	$sib_name1 = $rows[55];
	$sib_class1 = $rows[56];
	$sib_sno2 = $rows[57];
	$sib_name2 = $rows[58];
	$sib_class2 = $rows[59];
	$extra_curric = $rows[60];
	$stu_photo = $rows[61];
	$reason_seek = $rows[62];
	$reg_year = $rows[63];
	$reg_date = $rows[64];
	$parent_status = $rows[65];
	$gender_name = $rows[67];
	$me_height = $rows[68];
	$me_weight = $rows[69];
	$me_disease = $rows[70];
	$me_allergy = $rows[71];
	$me_details = $rows[72];
	$me_eyesight = $rows[73];
	$group_photo = $rows[74];
	$pay_id = $rows[75];
	$amount = $rows[76];
	$pay_date = $rows[77];
	$password = $rows[78];
	$uniqe_id = $rows[79];
	$age = $rows[80];
	$religion_other = $rows[81];
	$category_other = $rows[82];
	$r_address = $rows[83];
	$p_address = $rows[84];
	$nation_other = $rows[85];
	$sibling_status = $rows[86];



	$dateOfBirth = date('d.m.Y', strtotime(str_replace('.', '/', $dob)));


	$mpdf = new \Mpdf\Mpdf();
	$mpdf->SetHTMLHeader('<div style="text-align: right;font-weight:bold;text-transform: uppercase;">Application Number : ' . $ids . '</div>');
	$mpdf->SetTitle('Online Admission Registration');
	$mpdf->setFooter('<p style="text-align:center;"></p>');


	$mpdf->WriteHTML('<HTML><body><div class="container"><table width="100%"><tr><td style="width:85%;"><img src="public/images/title.png" style="" /></td><td style="width:15%;"><img src="https://loretoshimla.org/admission/pre-nursery/public/uploads/2025/studentphoto/' . $stu_photo . '" style="width:125px;height:125px;" /></td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr style="padding-right:20px;"><td style="width:22%;text-transform: uppercase;">Application No :</td><td  style="width:28%;border-bottom: 1px solid black;text-align:left;text-transform: uppercase;" >' . $ids . '</td><td style="width:28%;text-transform: uppercase;">Register Date/Time :</td><td  style="width:22%;border-bottom: 1px solid black;text-align:left;text-transform: uppercase;">' . $reg_date . '</td></tr></table>
	<br>
	<div style="width:100%;text-align:center;padding-top:5px;padding-bottom:5px;font-weight:bold;text-transform: uppercase;">Online Admission Registration for Academic Year 2025 - 2026</div>
	<br>
	<div style="background-color:#092d9bd9;width:100%;text-align:center;color:#fff;padding-top:5px;padding-bottom:5px;font-weight:bold;text-transform: uppercase;">Personal Information</div>
	<table width="100%" style="padding-top:10px;text-transform: uppercase;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Candidate Name :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $stu_name . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Date of Birth :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $dob . ' </td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Gender :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $gender_name . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Blood Group :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $bldgrp . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Religion :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $rlgn_name . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">If Religion Others :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $religion_other . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Category :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $caste_name . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">If Category Other :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $category_other . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Nationality :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $ntlaty_nme . '</td></tr></table>
    <table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">If Nationality Other :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $nation_other . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Mother Tongue :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $mtge_name . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Distance from School in KM :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $distance_school . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Aadhar Number :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $aadhar_no . '</td></tr></table>	
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Birth Certificate Number :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $birth_certno . '</td></tr></table>	
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Birth Certificate Date :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $birth_certdate . '</td></tr></table>	
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Single Child :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $single_child . '</td></tr></table>	
    <table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Sibling Status :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $sibling_status . '</td></tr></table>	

	<br><br>


<div style="background-color:#092d9bd9;width:100%;text-align:center;color:#fff;padding-top:5px;padding-bottom:5px;font-weight:bold;text-transform: uppercase;">Address</div>
	
	<table border="1" style="border-spacing: 0;" width="100%">
	<tr>
		<th width="14%" 
                style="text-align: left !important; padding: 5px 15px; border: 1px solid #000; background-color: #ddd;">
                #
        </th>
		<th width="43%" 
                style="text-align: left; padding: 5px 15px; border: 1px solid #000; background-color: #ddd;text-transform: uppercase;">
               Residential Address
        </th>
		<th width="43%" 
                style="text-align: left; padding: 5px 15px; border: 1px solid #000; background-color: #ddd;text-transform: uppercase;">
                Permanent Address
        </th>
	</tr>
	
	<tr>
		<td width="14%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Address</strong>
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $r_address . '
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $p_address . '
        </td>
	</tr>

	<tr>
		<td width="14%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Tehsil</strong>
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $r_taluk . '
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $p_taluk . '
        </td>
	</tr>
	<tr>
		<td width="14%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>District</strong>
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $r_district . '
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $p_district . '
        </td>
	</tr>
	<tr>
		<td width="14%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Pin Code</strong>
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $r_pincode . '
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $p_pincode . '
        </td>
	</tr>
	<tr>
		<td width="14%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>State</strong>
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $r_state . '
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $p_state . '
        </td>
	</tr>
	<tr>
		<td width="14%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Country</strong>
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $r_country . '
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $p_country . '
        </td>
	</tr>
</table>


<br><br>

	<div style="background-color:#092d9bd9;width:100%;text-align:center;color:#fff;padding-top:5px;padding-bottom:5px;font-weight:bold;text-transform: uppercase;">Parents Information</div>
	
	<table border="1" style="border-spacing: 0;" width="100%">
	<tr>
		<th
                style="text-align: left; padding: 5px 15px; border: 1px solid #000; background-color: #ddd;text-transform: uppercase;">
                #
        </th>
		<th
                style="text-align: left; padding: 5px 15px; border: 1px solid #000; background-color: #ddd;text-transform: uppercase;">
               Father
        </th>
		<th
                style="text-align: left; padding: 5px 15px; border: 1px solid #000; background-color: #ddd;">
                Mother
        
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Name</strong>
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $fa_name . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $mo_name . '
        </td>
		
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Annual Income</strong>
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $fa_income . '
        </td>
		<td  style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $mo_income . '
        </td>
		
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Occupation</strong>
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $fa_occu . '
        </td>
		<td  style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $mo_occu . '
        </td>
		
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Description</strong>
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $fa_descript . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $mo_descp . '
        </td>
	
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Place of Work</strong>
        </td>
		<td  style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $fa_workplace . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $mo_workplace . '
        </td>
		
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Office Address</strong>
        </td>
		<td  style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $fa_offaddres . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $mo_officeaddre . '
        </td>
		
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Office Telephone Number</strong>
        </td>
		<td  style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $fa_offtelephone . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $mo_offtele . '
        </td>
		
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Mobile Number</strong>
        </td>
		<td  style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $fa_mobile . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $mo_mobile . '
        </td>
		
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Alumni</strong>
        </td>
		<td  style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $fa_alumni . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $mo_alumni . '
        </td>
		
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Email Id</strong>
        </td>
		<td  style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $fa_email . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $mo_email . '
        </td>
		
	</tr>
    <tr>
        <td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Parent Status</strong>
        </td>
		
		<td colspan="2" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $parent_status . '
        </td>
		
		
	</tr>
</table>


<br><br>

<div style="background-color:#092d9bd9;width:100%;text-align:center;color:#fff;padding-top:5px;padding-bottom:5px;font-weight:bold;text-transform: uppercase;">Medical Details of the Child</div>
	
	<table border="1" style="border-spacing: 0;" width="100%">

	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                  <strong>Height</strong>
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $me_height . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Weight</strong>
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $me_weight . '
        </td>
	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Suffering from any Chronic Disease</strong>
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $me_disease . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   <strong>Allergy/Medical Description(if Any)</strong>
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $me_allergy . '
        </td>

	</tr>
	<tr>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Details</strong>
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $me_details . '
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   <strong>Eye sight(R) (L)</strong>
        </td>
		<td style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $me_eyesight . '
        </td>
	</tr>


</table>
<br><br>

<div style="background-color:#092d9bd9;width:100%;text-align:center;color:#fff;padding-top:5px;padding-bottom:5px;font-weight:bold;text-transform: uppercase;">Sibling Status</div>
	
	<table border="1" style="border-spacing: 0;" width="100%">
	<tr>
		<th width="14%" 
                style="text-align: left; padding: 5px 15px; border: 1px solid #000; background-color: #ddd;text-transform: uppercase;">
                #
        </th>
		<th width="43%" 
                style="text-align: left; padding: 5px 15px; border: 1px solid #000; background-color: #ddd;text-transform: uppercase;">
              Sibling I
        </th>
		<th width="43%" 
                style="text-align: left; padding: 5px 15px; border: 1px solid #000; background-color: #ddd;text-transform: uppercase;">
               Sibling II
        </th>
	</tr>
	<tr>
		<td width="14%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>S.NO.</strong>
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    I
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   II
        </td>
	</tr>
	<tr>
		<td width="14%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Name</strong>
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $sib_name1 . '
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                   ' . $sib_name2 . '
        </td>
	</tr>
	<tr>
		<td width="14%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    <strong>Class/School</strong>
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $sib_class1 . '
        </td>
		<td width="43%" style="text-align: left; padding: 5px 15px; border: 1px solid #000;text-transform: uppercase;">
                    ' . $sib_class2 . '
        </td>
	</tr>


</table>

<br>

<div style="background-color:#092d9bd9;width:100%;text-align:center;color:#fff;padding-top:5px;padding-bottom:5px;font-weight:bold;text-transform: uppercase;">Other Information</div>

<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Reason For Seeking Admission to this school :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $reason_seek . '</td></tr></table>
	
	<br>

	<div style="background-color:#092d9bd9;width:100%;text-align:center;color:#fff;padding-top:5px;padding-bottom:5px;font-weight:bold;text-transform: uppercase;">Undertaken by the Parents</div>
	<br>
	<p style="text-align:justify;font-size:15px;text-transform: uppercase;">We make our School a center where preferential love of the poor is lived out both in attitude and structures. I / We hereby certify that the above information provided by me / us is correct and I / We understand that if the information is found to be incorrect or false, the Child shall be automatically debarred from Selection / Admission without any information in this regard. I / We Understand that Application does not guarantee admission of My / Our Child and the incomplete forms will be rejected. I / We know that application fee is not refundabale. I / We have read the admission conditions. I / We accept the process of admission undertaken by the School Management and I Am / We are prepared to abide by the decisions taken thereby.</p>
<br>
		<table width="100%">
				<tr style ="margin-top:-100px !important;text-transform: uppercase;">
					<td style = "font-weight:bold;text-align:left;width:100%;font-size:15px;text-transform: uppercase;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature of the Father&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Signature of the Mother</td>
				</tr>
		</table>

<br>

<center>	<img src="https://loretoshimla.org/admission/pre-nursery/public/uploads/2025/groupphoto/' . $group_photo . '" class="imgcenter"/></center>
	   
<br>

	<div style="background-color:#092d9bd9;width:100%;text-align:center;color:#fff;padding-top:5px;padding-bottom:5px;font-weight:bold;text-transform: uppercase;">Payment Successful</div>


		<p style="font-size:15px;text-transform: uppercase;">Thank you for using online application for admission in class Pre-Nursery</p>

	<p style="font-size:18px;color:red;text-transform: uppercase;">Student Details</p>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Student Name :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $stu_name . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Application Number :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $reg_id . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Username :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $uniqe_id . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Password :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $password . '</td></tr></table>
	
	<p style="font-size:18px;color:red;">Payment Details</p>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Payment ID :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $pay_id . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Payment Date :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $pay_date . '</td></tr></table>
	<table width="100%" style="padding-top:10px;"><tr><td colspan="3" style="width:43%;text-transform: uppercase;">Amount Paid :</td><td style="border-bottom: 1px solid black;text-align:left;width:57%;text-transform: uppercase;" >' . $amount . '</td></tr></table>
	

	<br><br>
	<table width="100%">
				<tr style ="margin-top:-100px !important;text-transform: uppercase;">
					<td style = "font-weight:bold;text-align:left;width:100%;font-size:15px;text-transform: uppercase;">Date______________&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature of the Principal</td>
				</tr>
	</table>



	</div></body></HTML>');
	$mpdf->Output('Online Application Form_' . $ids . '.pdf', 'I');

}
?>
<style>
.imgcenter {
  display: block;
  margin-left: auto;
  margin-right: auto;
  width: 50% !important;
}  
 
</style>