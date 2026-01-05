<?php 
require_once "importance.php"; 

if(!User::loggedIn()){
	Config::redir("login.php"); 
}

// language handled centrally in inc/header.inc.php
?> 

<html>
<head>
	<title><?= t('hiv_full_name') ?> - <?= CONFIG::SYSTEM_NAME ?></title>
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
					<?= t('hiv_title') ?> <small><?= t('hiv_full_name') ?></small>
				</div>
				<div class='content-body'> 
					<?php Messages::info(t('hiv_info')); ?> 
					<div class='form-holder'> 
						<?php 
						
								if(isset($_POST['name']) ){
									$name = $_POST['name']; 
									$age = $_POST['age']; 
									$location = $_POST['location'];
									$mod = $_POST['m-o-c']; 
									$comments = $_POST['d-comment']; 
									
									if($name == "" || $age == "" || $location == "" || $mod == ""){
										Messages::error(t('all_fields_required'));
									} else {
										HIV::add($name, $age, $location, $mod, $comments);
									}
								}
							
							
							Db::formSpecial(
								array(t('name'), t('age'), t('location'), t('mode_of_contraction')), 
								3, 
								array("name", "age", "location", "m-o-c"),
								array("text", "text", "text", 'text'),  
								array(t('doctors_comment')), 
								array('d-comment'),  
								"", 
								"", 
								"",  
								t('add_data')
							);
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
