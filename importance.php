<?php
// importance.php
// This is the important file in the system.
// It initializes all the classes and core functionality.

ob_start();
@session_start();

// Define the root directory of the project (absolute path)
// This ensures paths work no matter where the script is called from
define('ROOT_PATH', __DIR__);

// Include language file (adjust path if needed)
require_once ROOT_PATH . '/inc/language.php';

// Secure autoloader using absolute paths
spl_autoload_register(function($className) {
    $filePath = ROOT_PATH . '/classes/' . $className . '.class.php';
    
    if (file_exists($filePath)) {
        require_once $filePath;
    } else {
        // Optional: Log or warn about missing class (for debugging)
        // error_log("Autoloader: Class '$className' not found at $filePath");
    }
});

// After autoloader is set, you can safely use classes like User, Db, etc.

// Get all information about the logged-in user
if (class_exists('User') && User::loggedIn()) {
    $token = $_COOKIE['emr-user'] ?? null;
    
    if ($token) {
        $userFirstName   = User::get($token, "firstName");
        $userSecondName  = User::get($token, "secondName");
        $userEmail       = User::get($token, "email");
        $userPassword    = User::get($token, "password");
        $userToken       = User::get($token, "token");
        $userStatus      = User::get($token, "status");
        $userPhone       = User::get($token, "phone");
        $userProfile     = User::get($token, "profile");
        $userGender      = User::get($token, "gender");
        $userRole        = User::get($token, "role");

        // Override role name if admin
        if ($userStatus == 1) {
            $userRole = "Admin";
        }
    }
}