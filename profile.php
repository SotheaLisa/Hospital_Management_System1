<?php 
require_once "importance.php"; 

if (!User::loggedIn()) {
    Config::redir("login.php"); 
}

// Get token from URL
$token = $_GET['token'] ?? '';
?> 

<!DOCTYPE html>
<html>
<head>
    <title><?= CONFIG::SYSTEM_NAME ?> | <?= t('profile') ?></title>
    <?php require_once "inc/head.inc.php"; ?>
</head>

<body>

<?php require_once "inc/header.inc.php"; ?>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2">
            <?php require_once "inc/sidebar.inc.php"; ?>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-7">
            <div class="content-area">

                <div class="content-header">
                    <?= t('profile') ?>
                    <small><?= t('view_profile') ?></small>
                </div>

                <div class="content-body">
                    <?php 
                    // Display user profile using the token
                    User::profile($token);
					

                    ?>
                </div>

            </div>
        </div>

        <!-- RIGHT SIDEBAR -->
        <div class="col-md-3">
            <img src="images/doc-background-one.png" class="img-responsive" alt="Background" /> 
        </div>

    </div>
</div>

</body>
</html>