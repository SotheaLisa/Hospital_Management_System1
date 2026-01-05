<?php 
require_once "importance.php"; 

if (!User::loggedIn()) {
    Config::redir("login.php"); 
}
?> 

<!DOCTYPE html>
<html lang="<?= getCurrentLanguage() ?>">
<head>
    <title><?= CONFIG::SYSTEM_NAME ?> | <?= t('patients') ?></title>
    <?php require_once "inc/head.inc.php"; ?>
    
    <!-- Khmer Font Support -->
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Khmer Font */
        body.khmer,
        .khmer * {
            font-family: 'Kantumruy Pro', 'Battambang', sans-serif !important;
        }
        
        /* Better table styling for Khmer */
        .khmer .table th,
        .khmer .table td {
            font-size: 15px;
            padding: 12px;
        }
        
        .khmer .badge {
            font-size: 18px !important;
        }
        
        .khmer .content-header {
            font-size: 22px;
        }
        
        .khmer .content-header small {
            font-size: 16px;
        }
    </style>
</head>

<body class="<?= getCurrentLanguage() == 'km' ? 'khmer' : '' ?>">

<?php require_once "inc/header.inc.php"; ?>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2">
            <?php require_once "inc/sidebar.inc.php"; ?>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10">
            <div class="content-area">

                <div class="content-header">
                    <?= t('patients') ?>
                    <small><?= t('patients_book_record') ?></small>
                </div>

                <div class="content-body">
                    <?php Patient::patientsBooks(); ?>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="js/jquery-3.6.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>