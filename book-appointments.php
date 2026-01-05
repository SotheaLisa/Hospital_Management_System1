<?php 
require_once "importance.php"; 
// language handled centrally in inc/header.inc.php
?> 

<html>
<head>
	<title><?= t('book_appointment') ?> - <?php echo CONFIG::SYSTEM_NAME; ?></title>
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
					<?= t('book_appointment') ?> <small><?= t('book_appointment_desc') ?></small>
				</div>
				<div class='content-body'> 
					<div class='form-holder'><br /><br />
						<?php
						
							if(isset($_POST['p-name'])){
								$name = $_POST['p-name']; 
								$number = $_POST['p-number']; 
								$phone = $_POST['p-phone']; 
								$message = $_POST['message'];
								$doctor = $_POST['a-doctor'];
								
								if($message == "" || $doctor == ""){
									Messages::error(t('all_fields_required'));
								} else {
									Appointment::send($name, $number, $phone, $message, $doctor);
								}
							}
						
							$patient = $_SESSION['patient'];
							
							$form = new Form(2, "post"); 
							$form->init(); 
							$form->textBox(t('full_name'), "p-name", "text", Patient::getP($patient, "name"), array("readonly") );
							$form->textBox(t('patient_number'), "p-number", "number", Patient::getP($patient, "number"), array("readonly") );
							$form->textBox(t('phone'), "p-phone", "number", Patient::getP($patient, "phone"), array("readonly"));
							$form->textarea(t('message'), "message", "" );
							Doctor::getArray("a-doctor", 2);
							$form->close(t('book_appointment'));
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
