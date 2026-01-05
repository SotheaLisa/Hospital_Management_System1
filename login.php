<?php 
require_once "importance.php"; 
if(User::loggedIn()){
	Config::redir("index.php"); 
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
	<title>LOGIN - NUM Health Care Centre</title>
	<?php require_once "inc/head.inc.php"; ?> 
	<style>
		:root {
			--primary-blue: #3ABAED;
			--primary-purple: #5B4CDB;
			--dark-bg: #1a2332;
			--light-bg: #f8f9fa;
			--shadow-sm: 0 2px 8px rgba(0,0,0,0.1);
			--shadow-md: 0 4px 16px rgba(0,0,0,0.15);
			--shadow-lg: 0 8px 32px rgba(0,0,0,0.2);
		}
		
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}
		
		body {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			min-height: 100vh;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			position: relative;
			overflow-x: hidden;
		}
		
		body::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: 
				radial-gradient(circle at 20% 50%, rgba(58, 186, 237, 0.1) 0%, transparent 50%),
				radial-gradient(circle at 80% 80%, rgba(91, 76, 219, 0.1) 0%, transparent 50%);
			pointer-events: none;
		}
		
		.login-container {
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 20px;
			position: relative;
			z-index: 1;
		}
		
		.login-card {
			background: white;
			border-radius: 24px;
			box-shadow: var(--shadow-lg);
			max-width: 1100px;
			width: 100%;
			overflow: hidden;
			animation: slideUp 0.6s ease-out;
		}
		
		@keyframes slideUp {
			from {
				opacity: 0;
				transform: translateY(30px);
			}
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}
		
		.login-header {
			background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-purple) 100%);
			color: white;
			padding: 50px 40px;
			text-align: center;
			position: relative;
			overflow: hidden;
		}
		
		.login-header::before {
			content: '';
			position: absolute;
			top: -50%;
			right: -10%;
			width: 300px;
			height: 300px;
			background: rgba(255, 255, 255, 0.1);
			border-radius: 50%;
		}
		
		.login-header::after {
			content: '';
			position: absolute;
			bottom: -30%;
			left: -5%;
			width: 200px;
			height: 200px;
			background: rgba(255, 255, 255, 0.1);
			border-radius: 50%;
		}
		
		.logo-container {
			position: relative;
			z-index: 1;
			margin-bottom: 25px;
		}
		
		.logo-container img {
			width: 120px;
			height: 120px;
			filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
			animation: float 3s ease-in-out infinite;
		}
		
		@keyframes float {
			0%, 100% {
				transform: translateY(0px);
			}
			50% {
				transform: translateY(-10px);
			}
		}
		
		.login-header h1 {
			margin: 0;
			font-size: 36px;
			font-weight: 700;
			position: relative;
			z-index: 1;
			letter-spacing: -0.5px;
		}
		
		.login-header p {
			margin: 12px 0 0 0;
			opacity: 0.95;
			font-size: 18px;
			position: relative;
			z-index: 1;
			font-weight: 300;
		}
		
		.login-body {
			padding: 60px 50px;
		}
		
		/* Role Selection */
		.role-selection-title {
			text-align: center;
			font-size: 28px;
			font-weight: 700;
			color: var(--dark-bg);
			margin-bottom: 15px;
		}
		
		.role-selection-subtitle {
			text-align: center;
			font-size: 16px;
			color: #666;
			margin-bottom: 50px;
		}
		
		.role-cards {
			display: flex;
			gap: 35px;
			justify-content: center;
			flex-wrap: wrap;
		}
		
		.role-card {
			background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
			border: 2px solid #e8e8e8;
			border-radius: 20px;
			padding: 40px 25px;
			width: 280px;
			text-align: center;
			transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
			cursor: pointer;
			text-decoration: none;
			display: block;
			position: relative;
			overflow: hidden;
		}
		
		.role-card::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.5) 100%);
			opacity: 0;
			transition: opacity 0.4s ease;
		}
		
		.role-card:hover {
			transform: translateY(-15px) scale(1.02);
			box-shadow: 0 20px 40px rgba(0,0,0,0.15);
			text-decoration: none;
		}
		
		.role-card:hover::before {
			opacity: 1;
		}
		
		.role-card.admin:hover {
			border-color: #ff6b6b;
			background: linear-gradient(135deg, #fff5f5 0%, #ffe5e5 100%);
		}
		
		.role-card.doctor:hover {
			border-color: var(--primary-blue);
			background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
		}
		
		.role-card.patient:hover {
			border-color: #10b981;
			background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
		}
		
		.role-icon {
			width: 110px;
			height: 110px;
			margin: 0 auto 25px;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 55px;
			transition: all 0.4s ease;
			position: relative;
			z-index: 1;
		}
		
		.role-card.admin .role-icon {
			background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
			box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3);
		}
		
		.role-card.doctor .role-icon {
			background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-purple) 100%);
			box-shadow: 0 8px 20px rgba(58, 186, 237, 0.3);
		}
		
		.role-card.patient .role-icon {
			background: linear-gradient(135deg, #10b981 0%, #059669 100%);
			box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
		}
		
		.role-card:hover .role-icon {
			transform: scale(1.15) rotate(10deg);
		}
		
		.role-title {
			font-size: 24px;
			font-weight: 700;
			color: var(--dark-bg);
			margin-bottom: 10px;
			position: relative;
			z-index: 1;
		}
		
		.role-description {
			font-size: 15px;
			color: #666;
			margin: 0;
			line-height: 1.5;
			position: relative;
			z-index: 1;
		}
		
		/* Login Form */
		.login-form-container {
			max-width: 500px;
			margin: 0 auto;
		}
		
		.form-title {
			text-align: center;
			margin-bottom: 40px;
		}
		
		.form-title h2 {
			font-size: 32px;
			font-weight: 700;
			color: var(--dark-bg);
			margin: 0 0 15px 0;
		}
		
		.form-title .role-badge {
			display: inline-block;
			padding: 10px 25px;
			border-radius: 25px;
			font-size: 15px;
			font-weight: 600;
			color: white;
			box-shadow: 0 4px 12px rgba(0,0,0,0.15);
		}
		
		.form-title .role-badge.admin {
			background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
		}
		
		.form-title .role-badge.doctor {
			background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-purple) 100%);
		}
		
		.form-group {
			margin-bottom: 28px;
		}
		
		.form-group label {
			display: block;
			font-weight: 600;
			color: var(--dark-bg);
			margin-bottom: 10px;
			font-size: 15px;
		}
		
		.form-control {
			width: 100%;
			padding: 15px 18px;
			border: 2px solid #e0e0e0;
			border-radius: 12px;
			font-size: 16px;
			transition: all 0.3s ease;
			background: #fafafa;
		}
		
		.form-control:focus {
			outline: none;
			border-color: var(--primary-blue);
			box-shadow: 0 0 0 4px rgba(58, 186, 237, 0.1);
			background: white;
		}
		
		.btn-login {
			width: 100%;
			padding: 16px;
			background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-purple) 100%);
			color: white;
			border: none;
			border-radius: 12px;
			font-size: 17px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.3s ease;
			margin-top: 15px;
			box-shadow: 0 4px 15px rgba(58, 186, 237, 0.3);
			text-transform: uppercase;
			letter-spacing: 0.5px;
		}
		
		.btn-login:hover {
			transform: translateY(-3px);
			box-shadow: 0 8px 25px rgba(58, 186, 237, 0.4);
		}
		
		.btn-login:active {
			transform: translateY(-1px);
		}
		
		.back-link {
			text-align: center;
			margin-top: 25px;
		}
		
		.back-link a {
			color: var(--primary-blue);
			text-decoration: none;
			font-weight: 600;
			font-size: 15px;
			transition: all 0.3s ease;
		}
		
		.back-link a:hover {
			color: var(--primary-purple);
			text-decoration: underline;
		}
		
		.alert {
			padding: 16px 20px;
			border-radius: 12px;
			margin-bottom: 25px;
			animation: shake 0.5s ease;
		}
		
		@keyframes shake {
			0%, 100% { transform: translateX(0); }
			25% { transform: translateX(-10px); }
			75% { transform: translateX(10px); }
		}
		
		.alert-danger {
			background: #fee;
			border: 2px solid #fcc;
			color: #c33;
			font-weight: 500;
		}
		
		@media (max-width: 768px) {
			.login-header {
				padding: 40px 30px;
			}
			
			.login-header h1 {
				font-size: 28px;
			}
			
			.logo-container img {
				width: 100px;
				height: 100px;
			}
			
			.role-cards {
				flex-direction: column;
				align-items: center;
			}
			
			.role-card {
				width: 100%;
				max-width: 320px;
			}
			
			.login-body {
				padding: 40px 25px;
			}
			
			.role-selection-title {
				font-size: 24px;
			}
		}
	</style>
</head>
<body>
	<div class="login-container">
		<div class="login-card">
			<div class="login-header">
				<div class="logo-container">
					<img src="images/logo.png" alt="NUM Health Care Centre Logo">
				</div>
				<h1>NUM Health Care Centre</h1>
				<p>Advanced Hospital Management System</p>
			</div>
			
			<div class="login-body">
				<?php 
				if(isset($_GET['attempt'])){
					// Login Form Section
					$status = $_GET['attempt'];
					$roleClass = ($status == 1) ? 'admin' : 'doctor';
					$roleTitle = ($status == 1) ? 'Administrator' : 'Doctor';
					$roleIcon = ($status == 1) ? '👨‍💼' : '👨‍⚕️';
					
					echo '<div class="login-form-container">';
					echo '<div class="form-title">';
					echo '<h2>' . $roleIcon . ' Login</h2>';
					echo '<span class="role-badge ' . $roleClass . '">' . $roleTitle . '</span>';
					echo '</div>';
					
					// Handle login submission
					if(isset($_POST['login-email'])){
						$email = $_POST['login-email']; 
						$password = $_POST['login-password'];
						if($email == "" || $password == ""){
							echo '<div class="alert alert-danger">⚠️ Please fill in all the fields</div>';
						} else {
							User::login($email, $password, $status);
						}
					}
				?>
					<form method="POST" action="">
						<div class="form-group">
							<label for="login-email">📧 Email Address</label>
							<input type="email" name="login-email" id="login-email" class="form-control" placeholder="Enter your email" required>
						</div>
						
						<div class="form-group">
							<label for="login-password">🔒 Password</label>
							<input type="password" name="login-password" id="login-password" class="form-control" placeholder="Enter your password" required>
						</div>
						
						<button type="submit" class="btn-login">Sign In</button>
					</form>
					
					<div class="back-link">
						<a href="login.php">← Back to role selection</a>
					</div>
				</div>
				<?php 
				} else {
					// Role Selection Section
				?>
					<h2 class="role-selection-title">Welcome Back</h2>
					<p class="role-selection-subtitle">Please select your role to continue</p>
					
					<div class="role-cards">
						<a href="login.php?attempt=1" class="role-card admin">
							<div class="role-icon">👨‍💼</div>
							<h3 class="role-title">Administrator</h3>
							<p class="role-description">Manage system settings, users, and oversight</p>
						</a>
						
						<a href="login.php?attempt=2" class="role-card doctor">
							<div class="role-icon">👨‍⚕️</div>
							<h3 class="role-title">Doctor</h3>
							<p class="role-description">Access patient records and appointments</p>
						</a>
						
						<a href="login-patient.php" class="role-card patient">
							<div class="role-icon">🤒</div>
							<h3 class="role-title">Patient</h3>
							<p class="role-description">View your appointments and medical history</p>
						</a>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
</body>
</html>