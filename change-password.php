<?php 
require_once "importance.php"; 

if(!User::loggedIn()){
	Config::redir("login.php"); 
}
?> 

<html>
<head>
	<title>Change Password<?php echo CONFIG::SYSTEM_NAME; ?></title>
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
					<?php echo function_exists('t') ? t('change_password_title') : 'Change Password'; ?>
					<small><?php echo function_exists('t') ? t('change_password_desc') : 'Change your account password'; ?></small>
				</div>
				<?php require_once "inc/alerts.inc.php";  ?> 
				<div class='content-body'> 
					<div class='form-holder'> 
						<?php 
							
							if(isset($_POST['o-p'])){
								$oldPassword = $_POST['o-p'];
								$newPassword = $_POST['n-p']; 
								$confirmPassword = $_POST['c-p']; 
								
								if(strlen($newPassword) < 5){
									Messages::error(t('password_min_length'));
								} else if($oldPassword == "" || $newPassword == ""){
									Messages::error(t('all_fields_required'));
								} else if($newPassword != $confirmPassword){
									Messages::error(t('passwords_do_not_match'));
								} else {
									User::changePassword($oldPassword, $newPassword);
								}
								
							}
							
							$form = new Form(2, "post"); 
							$form->init();
							$form->textBox(function_exists('t') ? t('old_password') : 'Old Password', "o-p", "password", "", "");
							$form->textBox(function_exists('t') ? t('new_password') : 'New Password', "n-p", "password", "", ""); 
							$form->textBox(function_exists('t') ? t('confirm_password') : 'Confirm Password', "c-p", "password", "", "");
							$form->close(function_exists('t') ? t('change_password_title') : 'Change Password'); 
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
