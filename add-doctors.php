<?php 
require_once "importance.php"; 

if(!User::loggedIn()){
	Config::redir("login.php"); 
}

// language handled centrally in inc/header.inc.php
?> 

<html>
<head>
	<title>Add Doctors - <?php echo CONFIG::SYSTEM_NAME; ?></title>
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
					<?php if(isset($_GET['token'])){ echo t('edit_doctor') . " <small>" . t('edit_doctor_desc') . "</small>"; } else { echo t('add_doctors') . " <small>" . t('add_doctors_desc') . "</small>"; } ?> 
				</div>
				<?php require_once "inc/alerts.inc.php";  ?> 
				<div class='content-body'> 
						
					<?php Messages::info(t('default_password')); ?> 
					<div class='form-holder'>
						<?php 
							$firstName = ""; 
							$secondName = "";
							$email = ""; 
							$phone = ""; 
							$role = ""; 
							$gender = ""; 
							$token = "";
							if(isset($_GET['token'])){
								$token = $_GET['token'];
								$firstName = User::get($token, "firstName"); 
								$secondName = User::get($token, "secondName");
								$email = User::get($token, "email"); 
								$phone = User::get($token, "phone"); 
								$role = User::get($token, "role"); 
								$gender = User::get($token, "gender"); 
							}
							if(isset($_POST['fn'])){
								$firstName = $_POST['fn']; 
								$secondName = $_POST['sn']; 
								$email = $_POST['em']; 
								$phone = $_POST['phone']; 
								$role = $_POST['role']; 
								if($token == ""){
									$gender = $_POST['gender']; 
								} else {
									$gender = "$gender"; 
								}
								
								if($firstName == "" || $secondName == "" || $email == "" || $phone == "" || $role == "" || $gender == ""){
									Messages::error(t('all_fields_required'));
								} else if (strlen($phone) != 10) {
									Messages::error(t('phone_must_be_10'));
								} else if (strpos($email, "@") === false && strpos($email, ".")) {
									Messages::error(t('invalid_email_format'));
								} else {
									Doctor::add($token, $firstName, $secondName, $email, $phone, $gender, $role);
								}
								
								
							}
							
							$form = new Form(3, "post");
							$form->init(); 
							$form->textBox(t('first_name'), "fn", "text", "$firstName", "");
							$form->textBox(t('second_name'), "sn", "text", "$secondName", "");
							$form->textBox(t('email'), "em", "text", "$email", "");
							$form->textBox(t('phone'), "phone", "number", "$phone", "");
							$form->textBox(t('role'), "role", "text", "$role", "");
							if(isset($_GET['token'] )){
								$form->textBox("Gender", "", "text", "$gender", array("disabled"));
							} else {
								$form->select("Gender", "gender", "", array("Male", "Female", "Other"));
							}
							if(isset($_GET['token'] )){
								$form->close(t('edit_doctor')); 
							} else {
								$form->close(t('add_doctor')); 
							}
							
						/*Db::formSpecial(
							array("First Name", "Second Name", "Email", "Phone", "Role e.g <i>Surgeon</i>"),
							3,
							array("fn", "sn", "em", "phone", "role"), 
							array("text", "text", "text", "number", "text"),  
							"", 
							"",  
							array("Gender"), 
							array("gender"), 
							array("Male", "Female", "Other"), 
							"Add Doctor") */?> 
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
