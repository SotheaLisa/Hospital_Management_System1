<?php 
require_once "importance.php"; 

if (!User::loggedIn()) {
    Config::redir("login.php"); 
}
?> 

<!DOCTYPE html>
<html>
<head>
    <title><?= CONFIG::SYSTEM_NAME ?> | <?= t('dashboard') ?></title>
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
                    <?= t('dashboard') ?>
                    <small><?= t('view_dashboard') ?></small>
                </div>

                <div class="content-body">
                    <div class="row">

                        <?php Dashboard::draw(t('outbreaks'), Dashboard::outbreaks(), "outbreaks.php"); ?>

                        <?php 
                        if ($userStatus == 1) {
                            Dashboard::draw(t('doctors_record'), Dashboard::doctors(), "doctors-record.php");
                        }
                        ?>

                        <?php Dashboard::draw(t('patients'), Dashboard::patients(), "patients.php"); ?>
                        <?php Dashboard::draw(t('patient_book'), Dashboard::getPatientRecords(), "patients.php"); ?>
                        <?php Dashboard::draw(t('appointments'), Dashboard::Appointments(), "appointments.php"); ?>
                        <?php Dashboard::draw(t('replied_appts'), Dashboard::repliedAppointMents(), "appointments.php"); ?>
                        <?php Dashboard::draw(t('hiv_record'), Dashboard::hivPatients(), "hiv.php"); ?>
                        <?php Dashboard::draw(t('change_password'), "", "change-password.php"); ?>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>
