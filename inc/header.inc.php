<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle language switch
if(isset($_GET['lang'])) {
    $_SESSION['language'] = $_GET['lang'];
    // Redirect to remove ?lang from URL
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// Set default language if not set
if(!isset($_SESSION['language'])) {
    $_SESSION['language'] = 'en';
}
$lang = $_SESSION['language'];
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= function_exists('t') ? t('app_name') : 'NUM Health Care Center' ?></title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <!-- Khmer Font Support -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ===== KHMER FONT SUPPORT ===== */
        body.khmer,
        .khmer * {
            font-family: 'Kantumruy Pro', 'Battambang', sans-serif !important;
        }

        /* ===== NAVBAR BASE ===== */
        .real-nav {
            background-color: #2196f3;
            border: none;
            border-radius: 0;
            margin-bottom: 0;
            min-height: 60px;
        }

        /* Make container-fluid FLEX */
        .real-nav .container-fluid {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 5px 15px;
        }

        /* Brand */
        .real-nav .navbar-brand {
            display: flex;
            align-items: center;
            color: #fff !important;
            font-weight: bold;
            font-size: 18px;
            padding: 10px 15px;
            white-space: nowrap;
            max-width: none;
        }

        /* Khmer brand text styling */
        .real-nav .navbar-brand.khmer-brand {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .real-nav .img-logo {
            height: 40px;
            margin-right: 12px;
            flex-shrink: 0;
        }

        /* Collapse should NOT break flex */
        .real-nav .navbar-collapse {
            display: flex !important;
            flex-grow: 1;
        }

        /* Normal nav items */
        .real-nav .navbar-nav {
            display: flex;
            align-items: center;
        }

        .real-nav .navbar-nav > li > a,
        .logout-item a {
            color: #fff !important;
            font-weight: 600;
            padding: 12px 20px;
            font-size: 14px;
        }

        /* Khmer nav items */
        .khmer .real-nav .navbar-nav > li > a,
        .khmer .logout-item a {
            font-size: 16px;
            font-weight: 600;
        }

        /* Language Switcher Styles */
        .language-switcher {
            display: inline-flex;
            align-items: center;
            margin-left: 15px;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .language-switcher a {
            color: #fff !important;
            text-decoration: none;
            padding: 8px 16px;
            margin: 0 5px;
            border: 2px solid #fff;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: transparent;
            font-size: 14px;
            white-space: nowrap;
        }

        /* Khmer language button */
        .language-switcher a.khmer-text {
            font-size: 16px;
            padding: 8px 14px;
            font-weight: 700;
        }

        .language-switcher a:hover {
            background: #fff;
            color: #2196f3 !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .language-switcher a.active {
            background: #fff;
            color: #2196f3 !important;
            font-weight: bold;
        }

        /* LOGOUT — FAR RIGHT */
        .logout-item {
            margin-left: auto;
            flex-shrink: 0;
        }

        .logout-item a {
            background: #f44336;
            border-radius: 6px;
            transition: all 0.3s ease;
            padding: 10px 20px;
        }

        /* Khmer logout button */
        .khmer .logout-item a {
            padding: 10px 24px;
            font-size: 16px;
        }

        .logout-item a:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Mobile */
        @media (max-width: 991px) {
            .real-nav .container-fluid {
                flex-wrap: wrap;
            }

            .real-nav .navbar-brand {
                font-size: 16px;
                max-width: 70%;
            }

            .real-nav .navbar-brand.khmer-brand {
                font-size: 18px;
            }
        }

        @media (max-width: 767px) {
            .real-nav .container-fluid {
                flex-wrap: wrap;
            }

            .real-nav .navbar-brand {
                font-size: 14px;
            }

            .real-nav .navbar-brand.khmer-brand {
                font-size: 16px;
            }

            .language-switcher {
                margin: 10px auto;
                width: 100%;
                justify-content: center;
            }

            .logout-item {
                margin-left: 0;
                width: 100%;
                text-align: center;
            }

            .logout-item a {
                display: inline-block;
                margin-top: 10px;
            }
        }
    </style>
</head>

<body class="<?= $lang == 'km' ? 'khmer' : '' ?>">

<nav role="navigation" class="navbar navbar-default real-nav">
    <div class="container-fluid">

        <!-- Brand + Toggle -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>

            <a href="index.php" class="navbar-brand <?= $lang == 'km' ? 'khmer-brand' : '' ?>">
                <img src="images/logo.png" class="img-responsive img-logo" alt="Logo">
                <?php echo function_exists('t') ? t('health_center') : 'NUM Health Care Center'; ?>
            </a>
        </div>

        <!-- Menu -->
        <div id="navbarCollapse" class="collapse navbar-collapse">
            <ul class="nav navbar-nav">
                <?php if (!User::loggedIn() && !Patient::isPatientIn()) { ?>
                    <li><a href="login.php"><?php echo function_exists('t') ? t('login') : 'Login'; ?></a></li>
                <?php } ?>
            </ul>
        </div>

        <!-- Language Switcher -->
        <div class='language-switcher'>
            <a href='?lang=en' class='<?php echo ($lang == "en") ? "active" : ""; ?>'>English</a>
            <a href='?lang=km' class='khmer-text <?php echo ($lang == "km") ? "active" : ""; ?>'>ខ្មែរ</a>
        </div>

        <!-- LOGOUT (RIGHT SIDE) -->
        <?php if (User::loggedIn() || Patient::isPatientIn()) { ?>
            <div class="logout-item">
                <a href="logout.php"><?php echo function_exists('t') ? t('logout') : 'LOGOUT'; ?></a>
            </div>
        <?php } ?>

    </div>
</nav>

<script src="js/jquery-3.6.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>