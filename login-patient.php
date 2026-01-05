<?php 
require_once "importance.php"; 
if(Patient::isPatientIn()){
	header("Location: patient-data.php");
	return; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<title>Patient Login - <?php echo CONFIG::SYSTEM_NAME; ?></title>
	<?php require_once "inc/head.inc.php"; ?>

<style>
body {
    margin: 0;
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: linear-gradient(135deg, #5f6dfb, #43c6f9);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* CARD */
.auth-card {
     width: 100%;
    max-width: 1000px;
    background: #fff;
    border-radius: 30px;
    overflow: hidden;
    box-shadow: 0 25px 70px rgba(0,0,0,0.25);
}

/* CARD HEADER */
.auth-header {
    background: linear-gradient(135deg, #43c6f9, #5f6dfb);
    padding: 50px 30px;
    text-align: center;
    color: #fff;
}

.auth-header img {
    width: 90px;
    margin-bottom: 15px;
}

.auth-header h1 {
    margin: 0;
    font-size: 30px;
    font-weight: 700;
}

.auth-header p {
    margin-top: 8px;
    font-size: 15px;
    opacity: 0.95;
}

/* CARD BODY */
.auth-body {
    padding: 45px 45px 40px;
    text-align: center;
}

/* TITLE */
.auth-body h2 {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 12px;
}

/* ROLE BADGE */
.role-badge {
    display: inline-block;
    background: linear-gradient(135deg, #43c6f9, #5f6dfb);
    color: #fff;
    padding: 10px 28px;
    border-radius: 50px;
    font-weight: 600;
    margin-bottom: 35px;
}

/* FORM */
.form-group {
    text-align: center;
    margin-bottom: 22px;
}

.form-group label {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: #333;
    text-align: left;
    width: 70%;
    margin-left: auto;
    margin-right: auto;
}

.form-control {
    width: 70%;
    padding: 14px 18px;
    border-radius: 14px;
    border: 1px solid #dce3ef;
    font-size: 15px;
    background: #f0f5ff;
    margin: 0 auto;
    display: block;
}

.form-control:focus {
    outline: none;
    border-color: #5f6dfb;
    box-shadow: 0 0 0 3px rgba(95,109,251,0.25);
}
/* BUTTON */
.login-btn {
    width: 20%;
    padding: 16px;
    border-radius: 16px;
    font-size: 16px;
    font-weight: 700;
    color: #fff;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, #43c6f9, #5f6dfb);
    box-shadow: 0 12px 30px rgba(95,109,251,0.45);
    margin-top: 10px;
}

.login-btn:hover {
    opacity: 0.95;
}

/* BACK LINK */
.back-link {
    margin-top: 25px;
}

.back-link a {
    color: #5f6dfb;
    font-weight: 600;
    text-decoration: none;
}

.back-link a:hover {
    text-decoration: underline;
}

/* RESPONSIVE */
@media (max-width: 480px) {
    .auth-body {
        padding: 35px 25px;
    }
}
</style>


</head>

<body>

<div class="auth-card">

    <!-- HEADER INSIDE CARD -->
    <div class="auth-header">
        <img src="images/logo.png" alt="Logo">
        <h1>NUM Health Care Centre</h1>
        <p>Advanced Hospital Management System</p>
    </div>

    <!-- BODY -->
    <div class="auth-body">

        <h2>🤒 Login</h2>
        <div class="role-badge">Patient</div>

        <?php 
            $phone = ""; 
            $number = "";

            if(isset($_POST['phone'])){
                $phone = $_POST['phone']; 
                $number = $_POST['p-number'];
                Patient::authorize($phone, $number);
            }
        ?>

        <form method="POST">
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" class="form-control"
                       value="<?php echo htmlspecialchars($phone); ?>" required>
            </div>

            <div class="form-group">
                <label>Patient Number</label>
                <input type="text" name="p-number" class="form-control"
                       value="<?php echo htmlspecialchars($number); ?>" required>
            </div>

            <button class="login-btn" type="submit">SIGN IN</button>
        </form>

        <div class="back-link">
            <a href="login.php">← Back to role selection</a>
        </div>

    </div>
</div>

</body>


</html>
