<?php 
require_once "importance.php"; 

if(!User::loggedIn()){
	Config::redir("login.php"); 
}

// language handled centrally in inc/header.inc.php
?> 

<html>
<head>
	<title>Add Patients - <?php echo CONFIG::SYSTEM_NAME; ?></title>
	<?php require_once "inc/head.inc.php";  ?> 
	
	 
</head>
<body>
	<?php require_once "inc/header.inc.php"; ?> 
	<div class='container-fluid'>
		<div class='row'>
			<div class='col-md-2'><?php require_once "inc/sidebar.inc.php"; ?></div> <!-- this should be a sidebar --> 
			<div class='col-md-7'>
				<div class='content-area'> 
				<div class='content-header'> 
					<?= t('add_patient') ?> <small><?= t('add_patient_desc') ?></small>
				</div>
				<?php require_once "inc/alerts.inc.php";  ?> 
				<div class='content-body'>
					<div class='form-holder' style='margin-top: 50px;'>
						<div class='badge-header'><?= t('patient_details') ?></div> 
						
						
					
						<?php
						
						if(isset($_GET['p-number'])){
							$patientNumber = $_GET['p-number'];
							echo "<h3>Patient Number: $patientNumber</h3>";
							
							$name = $_GET['name'];
							$location = $_GET['location'];
							$age = $_GET['age'];
							$gender = $_GET['gender'];
							$phone = $_GET['phone'];
							$dateOfBirth = $_GET['dateOfBirth'];
							
							$dataBirth = explode("-", $dateOfBirth);
							
							$dateOfBirth = preg_replace("#[^0-9-]#", "", $dataBirth[2]."-".$dataBirth[1]."-".$dataBirth[0]);
							
							$diagnosis = "";
							$prescription = "";
							$condition = "";
						} else {
							$patientNumber = substr(preg_replace("#[^0-9]#", "", md5(uniqid().time())), 0, 4);
							echo "<h3 style='color: #EF3235;'>Patient Number: <strong>$patientNumber</strong></h3>";
							$name = "";
							$location = "";
							$age = "";
							$gender = "";
							$phone = "";
							$dateOfBirth = "";
							$diagnosis = "";
							$prescription = "";
							$condition = "";
						}
						
						
						
						
						if(isset($_POST['p-name'])){
							$name = $_POST['p-name'];
							$location = $_POST['p-location']; 
							$age = $_POST['p-age']; 
							$phone = $_POST['p-phone'];
							$dateOfBirth = $_POST['p-birth'];
							$diagnosis = $_POST['p-diagnosis']; 
							$prescription = $_POST['p-prescription'];
							$gender = $_POST['gender']; 
							$condition = $_POST['condition'];
							
							Patient::add($name, $location, $age, $gender, $phone, $dateOfBirth, $diagnosis, $prescription, User::getToken(), $patientNumber, $condition); 
						}
						
						$form = new Form(3, "post");
						$form->init(); 
						$form->textBox(t('full_name'), "p-name", "text",  "$name", ""); 
						$form->textBox(t('location'), "p-location", "text",  "$location", "");
						$form->textBox(t('age'), "p-age", "number",  "$age", ""); 
						$form->textBox(t('phone'), "p-phone", "number",  "$phone", "");
						$form->textBox(t('date_of_birth'), "p-birth", "date", "$dateOfBirth", "");	
						$form->textarea(t('diagnosis'), "p-diagnosis", "$diagnosis");
						$form->textarea(t('prescriptions'), "p-prescription", "$prescription");
						$form->select(t('gender'), "gender", "$gender", array(t('male'), t('female'), t('other')) );
						$form->select(t('condition'), "condition", "$condition", array(t('inpatient'), t('outpatient')) );
						$form->close(t('submit_and_print')); 
						
						
						?>
					</div> 
				</div><!-- end of the content area --> 
				</div> 
				
			</div><!-- col-md-7 --> 

			<div class='col-md-3'>
				<img src='images/doc-background-one.png' class='img-responsive' /> 
			</div> <!-- this should be a sidebar -->
				
		</div> 
	</div> 
</body>
</html>
