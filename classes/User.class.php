<?php

class User {
    
    public static function loggedIn() {
        if (isset($_COOKIE['emr-user']) && $_COOKIE['emr-user'] != "") {
            return true; 
        }
        return false; 
    }

    public static function login($email, $password, $status) {
        $query = Db::fetch("users", "token", "email = ? AND password = ? AND status = ?", array($email, $password, $status), "", "", ""); 
        
        if (Db::count($query)) {
            Messages::success(t('login_succeeded'));
            $tokenArray = Db::num($query); 
            $token = $tokenArray[0]; 

            // This cookie will be saved for security purposes
            setcookie("emr-user", $token, time() + (60 * 60 * 24 * 7 * 30), "/", "", "", TRUE);

            Config::redir("index.php"); 
            return; 
        }
        
        $userType = ($status == 1) ? t('doctor') : t('admin');
        Messages::error(t('login_error') . " <strong>" . t('wait') . "</strong>, " . t('did_you_mean') . " " . $userType . "? " . t('please_click') . " <strong><a href='login.php'>" . t('here') . "</a></strong> " . t('to_login_as') . " " . $userType); 
    }

    public static function get($token, $field) {
        $query = Db::fetch("users", "$field", "token = ?", $token, "", "", "");
        
        if (Db::count($query) > 0) {
            $data = Db::num($query); 
            return $data[0] ?? ""; 
        }
        
        return "";
    }
    
    public static function getToken() {
        if (self::loggedIn()) {
            return $_COOKIE['emr-user']; 
        }
        return ""; 
    }
    
    public static function profile($token) {
        // Get user data
        $userFirstName = self::get($token, "firstName");
        $userSecondName = self::get($token, "secondName");
        $userEmail = self::get($token, "email");
        $userStatus = self::get($token, "status");
        $userPhone = self::get($token, "phone");
        $userGender = self::get($token, "gender");
        $userRole = self::get($token, "role");
        
        // Check if user exists
        if (empty($userFirstName) && empty($userSecondName)) {
            echo "<div class='alert alert-warning'>" . t('user_not_found') . "</div>";
            return;
        }
        
        // Set role based on status
        if ($userStatus == 1) {
            $userRole = t('admin');
        } else {
            $userRole = t('doctor');
        }
        
        // Translate gender
        $userGenderTranslated = ($userGender == "Male") ? t('male') : t('female');
        
        ?>
        <div class="profile-container">
            <div class="form-group">
                <label><?= t('first_name') ?></label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($userFirstName) ?>" readonly>
            </div>
            
            <div class="form-group">
                <label><?= t('second_name') ?></label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($userSecondName) ?>" readonly>
            </div>
            
            <div class="form-group">
                <label><?= t('email') ?></label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($userEmail) ?>" readonly>
            </div>
            
            <div class="form-group">
                <label><?= t('role') ?></label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($userRole) ?>" readonly>
            </div>
            
            <div class="form-group">
                <label><?= t('gender') ?></label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($userGenderTranslated) ?>" readonly>
            </div>
            
            <div class="form-group">
                <label><?= t('phone') ?></label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($userPhone) ?>" readonly>
            </div>
        </div>
        <?php
    }
    
    public static function changePassword($oldPassword, $newPassword) {
        if (!self::loggedIn()) {
            Messages::error(t('login_first')); 
            return; 
        }
        
        $query = Db::fetch("users", "password", "token = ?", self::getToken(), "", "", "");
        
        if (Db::count($query) > 0) {
            $dataCurrentPassword = Db::num($query); 
            $currentPassword = $dataCurrentPassword[0]; 
            
            if ($currentPassword != $oldPassword) {
                Messages::error(t('old_password_not_found')); 
                return; 
            }
            
            Db::update("users", array("password"), array($newPassword), "token = ?", self::getToken()); 
            Messages::success(t('password_updated')); 
        }
    }
}