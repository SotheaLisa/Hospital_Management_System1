<?php 
/**
 * Unified Sidebar Navigation
 * Combines Version 1 (Styles & Active State) with Version 2 (Session & Role Logic)
 */

$current_page = basename($_SERVER['PHP_SELF']);

// Helper function to determine if a menu item is active
function checkActive($pageName, $current) {
    // Handles both exact matches and profile token matches
    if ($pageName === $current || (strpos($current, $pageName) !== false && $pageName !== 'index.php')) {
        return "active";
    }
    return "";
}

// Fallback for user data to prevent errors
$uName = isset($userFirstName) ? $userFirstName : "User";
$uRole = isset($userRole) ? $userRole : "Staff";
$uToken = isset($userToken) ? $userToken : "";
?>

<style>
/* Sidebar Container */
.sidebar {
    background-color: #e3f2fd;
    min-height: 100vh;
    padding-bottom: 30px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* User Profile Section */
.user-info-box {
    padding: 30px 15px;
    text-align: center;
}

.user-profile-img {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #fff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    margin: 0 auto 15px auto;
    display: block;
}

.user-names {
    font-weight: 700;
    font-size: 19px;
    color: #003366;
    margin-bottom: 5px;
}

.user-role {
    color: #007bff;
    font-size: 14px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Menu Items */
.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li {
    position: relative;
    margin: 5px 15px;
}

.sidebar-menu li a {
    display: flex;
    align-items: center;
    padding: 12px 18px;
    color: #004a99;
    text-decoration: none !important;
    font-weight: 500;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.sidebar-menu li a:hover {
    background-color: rgba(186, 217, 247, 0.5);
}

/* Active State Styles */
.sidebar-menu li.active a {
    background-color: #bad9f7;
    color: #0056b3;
    font-weight: 600;
}

/* The Blue Vertical Strip for Active Item */
.sidebar-menu li.active::before {
    content: "";
    position: absolute;
    left: -15px;
    top: 15%;
    height: 70%;
    width: 5px;
    background-color: #007bff;
    border-radius: 0 5px 5px 0;
}

.sidebar-menu-icon {
    width: 20px;
    height: 20px;
    margin-right: 15px;
    opacity: 0.8;
}
</style>

<div class='sidebar'>
    <div class='sidebar-area'>
        
        <?php if(User::loggedIn()): ?>
            <div class="user-info-box">
                <?php 
                    // Select photo based on user status (1 = Admin)
                    $profilePhoto = ($userStatus == 1) 
                        ? 'https://tse4.mm.bing.net/th/id/OIP.n0waXJvNzJqj3wmDBfS1ZwHaHa?rs=1&pid=ImgDetMain&o=7&rm=3' 
                        : 'https://www.pngmart.com/files/21/Female-Doctor-PNG-Isolated-Photo.png'; 
                ?>
                <img src='<?php echo $profilePhoto; ?>' class='user-profile-img' />
                <div class='user-names'><?php echo $uName; ?></div>
                <div class='user-role'><?php echo $uRole; ?></div>
            </div>

            <ul class='sidebar-menu'>
                <li class='<?php echo checkActive("index.php", $current_page); ?>'>
                    <a href='index.php'><img class='sidebar-menu-icon' src='images/ic_account_balance_wallet_white_24dp.png' /> <?php echo function_exists('t') ? t('dashboard') : 'Dashboard'; ?></a>
                </li>
                
                <li class='<?php echo checkActive("profile.php", $current_page); ?>'>
                    <a href='profile.php?token=<?php echo $uToken; ?>'><img class='sidebar-menu-icon' src='images/ic_account_box_white_24dp.png' /> <?php echo function_exists('t') ? t('profile') : 'Profile'; ?></a>
                </li>

                <li class='<?php echo checkActive("patients.php", $current_page); ?>'>
                    <a href='patients.php'><img class='sidebar-menu-icon' src='images/ic_assignment_ind_white_24dp.png' /> <?php echo function_exists('t') ? t('patient_book') : 'Patients Book'; ?></a>
                </li>


                <?php if($userStatus == 1): ?>
                    <li class='<?php echo checkActive("add-doctors.php", $current_page); ?>'>
                        <a href='add-doctors.php'><img class='sidebar-menu-icon' src='images/ic_group_add_white.png' /> <?php echo function_exists('t') ? t('add_doctors') : 'Add Doctors'; ?></a>
                    </li>
                    <li class='<?php echo checkActive("doctors-record.php", $current_page); ?>'>
                        <a href='doctors-record.php'><img class='sidebar-menu-icon' src='images/ic_group_add_white.png' /> <?php echo function_exists('t') ? t('doctors_record') : "Doctors' Records"; ?></a>
                    </li>
                    <li class='<?php echo checkActive("add-outbreak.php", $current_page); ?>'>
                        <a href='add-outbreak.php'><img class='sidebar-menu-icon' src='images/ic_group_work_white_24dp.png' /> <?php echo function_exists('t') ? t('add_an_outbreak') : 'Add Outbreaks'; ?></a>
                    </li>
                <?php else: ?>
                    <li class='<?php echo checkActive("new-patient.php", $current_page); ?>'>
                        <a href='new-patient.php'><img class='sidebar-menu-icon' src='images/ic_group_add_white.png' /> <?php echo function_exists('t') ? t('add_patient') : 'Add Patient'; ?></a>
                    </li>
                <?php endif; ?>

                <li class='<?php echo checkActive("appointments.php", $current_page); ?>'>
                    <a href='appointments.php'><img class='sidebar-menu-icon' src='images/ic_alarm_white_24dp.png' /> <?php echo function_exists('t') ? t('appointments') : 'Appointment'; ?></a>
                </li>
                
                <li class='<?php echo checkActive("outbreaks.php", $current_page); ?>'>
                    <a href='outbreaks.php'><img class='sidebar-menu-icon' src='images/ic_group_work_white_24dp.png' /> <?php echo function_exists('t') ? t('outbreaks') : 'Likely Outbreaks'; ?></a>
                </li>
                
                <li class='<?php echo checkActive("hiv.php", $current_page); ?>'>
                    <a href='hiv.php'><img class='sidebar-menu-icon' src='images/ic_error_outline_white_24dp.png' /> <?php echo function_exists('t') ? t('hiv_title') : 'HIV Case Work'; ?></a>
                </li>
                
                <li class='<?php echo checkActive("reports.php", $current_page); ?>'>
                    <a href='reports.php'><img class='sidebar-menu-icon' src='images/ic_receipt_white_24dp.png' /> <?php echo function_exists('t') ? t('hiv_records') : 'HIV Reports'; ?></a>
                </li>
            </ul>

        <?php elseif(Patient::isPatientIn()): ?>
            <div class="user-info-box">
                <img src='https://images.rawpixel.com/image_png_800/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDIzLTAxL3M3Ny1tY2tpbnNleS03NjExLXBvbS1qb2IxNjYwXzEucG5n.png' class='user-profile-img' />
                <div class='user-names'><?php echo Patient::getP($_SESSION['patient'], "name"); ?></div>
                <div class='user-role'>Patient</div>
            </div>

            <ul class='sidebar-menu'>
                <li class='<?php echo checkActive("patient-data.php", $current_page); ?>'>
                    <a href='patient-data.php'><img class='sidebar-menu-icon' src='images/ic_account_balance_wallet_white_24dp.png' /> <?php echo function_exists('t') ? t('your_data') : 'Your Data'; ?></a>
                </li>
                <li class='<?php echo checkActive("book-appointments.php", $current_page); ?>'>
                    <a href='book-appointments.php'><img class='sidebar-menu-icon' src='images/ic_alarm_white_24dp.png' /> <?php echo function_exists('t') ? t('book_appointment') : 'Book Appointment'; ?></a>
                </li>
                <li class='<?php echo checkActive("p-sent-appointments.php", $current_page); ?>'>
                    <a href='p-sent-appointments.php'><img class='sidebar-menu-icon' src='images/ic_alarm_white_24dp.png' /> <?php echo function_exists('t') ? t('sent_requests') : 'Sent Requests'; ?></a>
                </li>
                <li class='<?php echo checkActive("p-reply-appointments.php", $current_page); ?>'>
                    <a href='p-reply-appointments.php'><img class='sidebar-menu-icon' src='images/ic_alarm_white_24dp.png' /> <?php echo function_exists('t') ? t('doctor_replies') : 'Doctor Replies'; ?></a>
                </li>
                <hr style="margin: 10px 20px; border-color: #bad9f7;">
                <li>
                    <a href='logout.php'><img class='sidebar-menu-icon' src='images/ic_group_work_white_24dp.png' /> <?php echo function_exists('t') ? t('logout') : 'Logout'; ?></a>
                </li>
            </ul>
        <?php endif; ?>

    </div>
</div>
