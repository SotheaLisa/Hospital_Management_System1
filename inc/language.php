<?php
// language.php - simple translation store
// This file expects sessions to be started by the including script (importance.php or header.inc.php)

// Ensure language session key exists
if (!isset($_SESSION)) {
    @session_start();
}
if (!isset($_SESSION['language'])) {
    $_SESSION['language'] = 'en';
}
$lang = $_SESSION['language'];

// English translations
$translations_en = [
    'app_name' => 'NUM Health Care Center',
    'health_center' => 'NUM Health Care Center',
    'logout' => 'LOGOUT',

    // Common / navigation
    'dashboard' => 'Dashboard',
    'profile' => 'Profile',
    'patients' => 'Patients',
    'patient_book' => 'Patient Book',
    'patients_book' => 'Patients Book',
    'add_patient' => 'Add Patient',
    'add_doctors' => 'Add Doctors',
    'doctors_record' => 'Doctors\' Records',
    'appointments' => 'Appointments',
    'book_appointment' => 'Book Appointment',

    // Labels used by pages we modified
    'view_dashboard' => 'View your dashboard',
    'outbreaks' => 'Outbreaks',
    'replied_appts' => 'Replied Appts.',
    'hiv_title' => 'HIV',
    'hiv_full_name' => 'Human Immune Deficiency Virus',
    'hiv_info' => 'Information of the people living with HIV. This will help hospital during campaigns on HIV awareness in muranga',
    'hiv_records' => 'HIV Records',
    'hiv_record' => 'HIV Record',
    'mode_of_contraction' => 'mode of Contraction',
    'doctors_comment' => "Doctor's Comment",
    'add_data' => 'Add Data',

    // Patient / Doctor / Form related
    'first_name' => 'First Name',
    'second_name' => 'Second Name',
    'email' => 'Email',
    'phone' => 'Phone',
    'role' => 'Role',
    'gender' => 'Gender',
    'male' => 'Male',
    'female' => 'Female',
    'other' => 'Other',
    'full_name' => 'Full Name',
    'location' => 'Location',
    'age' => 'Age',
    'date_of_birth' => 'Date of Birth',
    'diagnosis' => 'Diagnosis',
    'prescriptions' => 'Prescriptions',
    'patient_number' => 'Patient Number',
    'patient_no' => 'Patient No',
    'name' => 'Name',
    'doctor' => 'Doctor',
    'admin' => 'Admin',
    'surgeon' => 'Surgeon',
    'patient' => 'Patient',

    // Outbreaks
    'record_an_outbreak' => 'Record an outbreak',
    'add_an_outbreak' => 'Add an outbreak',
    'add_outbreaks' => 'Add Outbreaks',
    'likely_outbreaks' => 'Likely Outbreaks',
    'edit_outbreak' => 'Edit Outbreak',
    'available_outbreak' => 'Available outbreak',
    'available_outbreaks_in_the_system' => 'Available outbreaks in the system',
    'outbreak' => 'Outbreak',
    'comments' => 'Comments',
    'measures' => 'Measures',
    'edit' => 'Edit',
    'recorded' => 'Recorded',

    // UI messages and buttons
    'default_password' => 'The default password is <strong>hospital</strong>',
    'edit_doctor' => 'Edit Doctor',
    'edit_doctor_desc' => 'Edit this doctor',
    'add_doctor' => 'Add Doctor',
    'add_doctors_desc' => 'Add doctors into the system',
    'add_patient_desc' => 'New patient? Add them here',
    'patient_details' => 'Patient Details',
    'submit_and_print' => 'Submit and Print',
    'book_appointment_desc' => 'Book an appointment with a given doctor',

    // Generic
    'view' => 'View',
    'close' => 'Close',
    'save' => 'Save',
    'cancel' => 'Cancel',
    'submit' => 'Submit',
    'record' => 'Record',
    'records' => 'Records',
    'date' => 'Date',
    'message' => 'Message',
    'action' => 'Action',
    'reply' => 'Reply',
    'print' => 'Print',
    'print_download' => 'Print & Download',
    
    // Table headers
    'attended' => 'Attended',
    'served_on' => 'Served On',
    'served_by' => 'Served By',
    'contact' => 'Contact',
    'details' => 'DETAILS',
    
    // Profile & Auth
    'view_profile' => 'View Profile',
    'user_not_found' => 'User not found',
    'login_succeeded' => 'Login Succeeded',
    'login_error' => 'Either your email or password is incorrect.',
    'wait' => 'WAIT',
    'did_you_mean' => 'did you mean to login as',
    'please_click' => 'Please click',
    'here' => 'HERE',
    'to_login_as' => 'to log in as',
    'login_first' => 'Login first!',
    
    // Password
    'change_password' => 'Change Password',
    'old_password_not_found' => 'Your old password could not be found in the system',
    'password_updated' => 'Your password has been updated',
    
    // Patient records
    'patients_book_record' => 'Patients\' book / record',
    'no_records_moment' => 'There are no records at the moment',
    'all_fields_required' => 'All fields are required',
    'phone_format_error' => 'Please note phone must be in form of 0712345678, i.e ten digits',
    'invalid_patient_token' => 'Invalid patient token!',
    'patient_number_not_exist' => 'This number does not exist in the system',
    'must_provide_number' => 'You must provide a number',
    'details_not_match' => 'Details you entered could not match any of our records',
    'details_not_valid' => 'Details entered are not valid. Make sure you fill in all the fields or check for white spaces',
    'no_data_in_system' => 'You currently have no data in the system',
    'hospital_name' => 'Murang\'a Referral Hospital',
    
    // Appointments
    'replied_appointments' => 'Replied Appointments',
    'your_data' => 'Your Data',
    'sent_appointments' => 'Sent Appointments',
    'replies' => 'Replies',
    
];

// Common validation / form messages
$translations_en['password_min_length'] = 'New password must be 5 characters';
$translations_en['passwords_do_not_match'] = 'Oops! Your password did not match';
$translations_en['phone_must_be_10'] = 'Phone must be 10 characters';
$translations_en['invalid_email_format'] = 'You entered invalid email. Email must be in the form example@example.com';
$translations_en['login'] = 'Login';
$translations_en['sent_requests'] = 'Sent Requests';
$translations_en['doctor_replies'] = "Doctor Replies";
$translations_en['patient_data_title'] = 'Patient Data';
$translations_en['patient_data_desc'] = 'this is your data';
$translations_en['patient_data'] = 'Patient Data';
$translations_en['this_is_your_data'] = 'this is your data';
$translations_en['outbreaks_title'] = 'Outbreaks';
$translations_en['outbreaks_desc'] = 'Available outbreaks in the system';
$translations_en['reports_title'] = 'HIV Reports';
$translations_en['hiv_reports'] = 'HIV Reports';
$translations_en['reports_desc'] = 'Reports and summaries on HIV cases';
$translations_en['reply_appointment_title'] = 'Reply to Appointment';
$translations_en['profile_title'] = 'Profile';
$translations_en['print_title'] = 'Print';
$translations_en['p_sent_title'] = 'Sent Requests';
$translations_en['p_reply_title'] = 'Doctor Replies';
$translations_en['new_patient_title'] = 'New Patient';
$translations_en['change_password_title'] = 'Change Password';
$translations_en['reply_appointment_desc'] = 'Reply appointment';
$translations_en['reply_appointment_button'] = 'Reply Appointment';
$translations_en['print_desc'] = "Print this patient's receipt for medicine collection";
$translations_en['p_sent_desc'] = 'View your sent appointments';
$translations_en['p_reply_desc'] = 'View your replied appointments';
$translations_en['new_patient_desc'] = 'New patient';
$translations_en['submit_number'] = 'Submit Number';
$translations_en['new_patient_link'] = 'New Patient';
$translations_en['change_password_desc'] = 'Change your account password';
$translations_en['old_password'] = 'Old Password';
$translations_en['new_password'] = 'New Password';
$translations_en['confirm_password'] = 'Confirm Password';

// Additional class error keys
$translations_en_add = [
    'must_be_logged_in' => 'You must be logged in',
    'must_be_logged_in_action' => 'You must be logged in to complete this action',
    'please_enter_message' => 'Please enter a message',
    'birth_age_mismatch' => 'You have indicated that patient was born %s, therefore they cannot be of %s YRS, the correct age should be %s YRS. (%s - %s = %s YRS). Please correct the details'
];

// Khmer translations (complete translation set)
$translations_km = [
    'app_name' => 'មជ្ឈមណ្ឌលថែទាំសុខភាព NUM',
    'health_center' => 'មជ្ឈមណ្ឌលសុខាភិបាល NUM',
    'logout' => 'ចាកចេញ',

    'dashboard' => 'ផ្ទាំងគ្រប់គ្រង',
    'profile' => 'ប្រវត្តិរូប',
    'patients' => 'អ្នកជំងឺ',
    'patient_book' => 'សៀវភៅអ្នកជំងឺ',
    'patients_book' => 'បញ្ជីអ្នកជំងឺ',
    'add_patient' => 'បន្ថែមអ្នកជំងឺ',
    'add_doctors' => 'បន្ថែមគ្រូពេទ្យ',
    'doctors_record' => 'កំណត់ត្រាគ្រូពេទ្យ',
    'appointments' => 'ការណាត់ជួប',
    'book_appointment' => 'ណាត់ជួប',

    'view_dashboard' => 'មើលផ្ទាំងគ្រប់គ្រងរបស់អ្នក',
    'outbreaks' => 'ការផ្ទុះជំងឺ',
    'replied_appts' => 'ការណាត់ជួបដែលបានឆ្លើយតប',
    'hiv_title' => 'មេរោគអេដស៍',
    'hiv_full_name' => 'មេរោគមនុស្សបំផ្លាញប្រព័ន្ធភាពសុំា',
    'hiv_info' => 'ព័ត៌មានអំពីមនុស្សដែលរស់នៅជាមួយមេរោគអេដស៍។ នេះនឹងជួយមន្ទីរពេទ្យក្នុងអំឡុងពេលយុទ្ធនាការលើការយល់ដឹងអំពីមេរោគអេដស៍នៅក្នុង muranga',
    'hiv_records' => 'កំណត់ត្រាមេរោគអេដស៍',
    'hiv_record' => 'កំណត់ត្រា HIV',
    'mode_of_contraction' => 'របៀបនៃការឆ្លង',
    'doctors_comment' => 'មតិយោបល់គ្រូពេទ្យ',
    'add_data' => 'បន្ថែមទិន្នន័យ',

    'first_name' => 'នាមត្រកូល',
    'second_name' => 'នាមខ្លួន',
    'email' => 'អ៊ីមែល',
    'phone' => 'ទូរស័ព្ទ',
    'role' => 'តួនាទី',
    'gender' => 'ភេទ',
    'male' => 'ប្រុស',
    'female' => 'ស្រី',
    'other' => 'ផ្សេងទៀត',
    'full_name' => 'ឈ្មោះពេញ',
    'location' => 'ទីតាំង',
    'age' => 'អាយុ',
    'date_of_birth' => 'ថ្ងៃខែឆ្នាំកំណើត',
    'diagnosis' => 'ការធ្វើរោគវិនិច្ឆ័យ',
    'prescriptions' => 'វេជ្ជបញ្ជា',
    'patient_number' => 'លេខអ្នកជំងឺ',
    'patient_no' => 'លេខអ្នកជំងឺ',
    'name' => 'ឈ្មោះ',
    'doctor' => 'គ្រូពេទ្យ',
    'admin' => 'អ្នកគ្រប់គ្រង',
    'surgeon' => 'ពេទ្យវះកាត់',
    'patient' => 'អ្នកជំងឺ',

    'record_an_outbreak' => 'កត់ត្រាការផ្ទុះជំងឺ',
    'add_an_outbreak' => 'បន្ថែមការផ្ទុះជំងឺ',
    'add_outbreaks' => 'បន្ថែមការផ្ទុះជំងឺ',
    'likely_outbreaks' => 'ការផ្ទុះជំងឺដែលអាចកើតមាន',
    'edit_outbreak' => 'កែសម្រួលការផ្ទុះជំងឺ',
    'available_outbreak' => 'ការផ្ទុះជំងឺដែលមាន',
    'available_outbreaks_in_the_system' => 'ការផ្ទុះជំងឺដែលមានក្នុងប្រព័ន្ធ',
    'outbreak' => 'ការផ្ទុះជំងឺ',
    'comments' => 'មតិយោបល់',
    'measures' => 'វិធានការ',
    'edit' => 'កែសម្រួល',
    'recorded' => 'កាលបរិច្ឆេទកត់ត្រា',

    'default_password' => 'ពាក្យសម្ងាត់ដើមគឺ <strong>hospital</strong>',
    'edit_doctor' => 'កែសម្រួលគ្រូពេទ្យ',
    'edit_doctor_desc' => 'កែសម្រួលគ្រូពេទ្យ',
    'add_doctor' => 'បន្ថែមគ្រូពេទ្យ',
    'add_doctors_desc' => 'បន្ថែមគ្រូពេទ្យទៅក្នុងប្រព័ន្ធ',
    'add_patient_desc' => 'អ្នកជំងឺថ្មី? បន្ថែមពួកគេទីនេះ',
    'patient_details' => 'ព័ត៌មានអ្នកជំងឺ',
    'submit_and_print' => 'ដាក់ស្នើ និងបោះពុម្ព',
    'book_appointment_desc' => 'ណាត់ជួបជាមួយគ្រូពេទ្យ',

    'view' => 'មើល',
    'close' => 'បិទ',
    'save' => 'រក្សាទុក',
    'cancel' => 'បោះបង់',
    'submit' => 'ដាក់ស្នើ',
    'record' => 'កំណត់ត្រា',
    'records' => 'កំណត់ត្រា',
    'date' => 'កាលបរិច្ឆេទ',
    'message' => 'សារ',
    'action' => 'សកម្មភាព',
    'reply' => 'ឆ្លើយតប',
    'print' => 'បោះពុម្ព',
    'print_download' => 'បោះពុម្ព និងទាញយក',
    
    'attended' => 'បានចូលរួម',
    'served_on' => 'បម្រើនៅ',
    'served_by' => 'បម្រើដោយ',
    'contact' => 'ទំនាក់ទំនង',
    'details' => 'ព័ត៌មានលម្អិត',
    
    'view_profile' => 'មើលប្រវត្តិរូប',
    'user_not_found' => 'រកមិនឃើញអ្នកប្រើប្រាស់',
    'login_succeeded' => 'ចូលប្រើប្រាស់បានជោគជ័យ',
    'login_error' => 'អ៊ីមែល ឬពាក្យសម្ងាត់របស់អ្នកមិនត្រឹមត្រូវ',
    'wait' => 'រង់ចាំ',
    'did_you_mean' => 'តើអ្នកចង់ចូលជា',
    'please_click' => 'សូមចុច',
    'here' => 'ទីនេះ',
    'to_login_as' => 'ដើម្បីចូលជា',
    'login_first' => 'សូមចូលប្រើប្រាស់ជាមុនសិន',
    
    'change_password' => 'ផ្លាស់ប្តូរពាក្យសម្ងាត់',
    'old_password_not_found' => 'ពាក្យសម្ងាត់ចាស់របស់អ្នករកមិនឃើញក្នុងប្រព័ន្ធ',
    'password_updated' => 'ពាក្យសម្ងាត់របស់អ្នកត្រូវបានធ្វើបច្ចុប្បន្នភាព',
    
    'patients_book_record' => 'សៀវភៅ / កំណត់ត្រាអ្នកជំងឺ',
    'no_records_moment' => 'មិនមានកំណត់ត្រានៅពេលនេះទេ',
    'all_fields_required' => 'ត្រូវការបំពេញគ្រប់ប្រអប់ទាំងអស់',
    'phone_format_error' => 'សូមចំណាំលេខទូរស័ព្ទត្រូវតែមានទម្រង់ 0712345678 គឺមានដប់ខ្ទង់',
    'invalid_patient_token' => 'លេខសម្គាល់អ្នកជំងឺមិនត្រឹមត្រូវ!',
    'patient_number_not_exist' => 'លេខនេះមិនមាននៅក្នុងប្រព័ន្ធទេ',
    'must_provide_number' => 'អ្នកត្រូវតែផ្តល់លេខ',
    'details_not_match' => 'ព័ត៌មានលម្អិតដែលអ្នកបានបញ្ចូលមិនត្រូវគ្នាជាមួយកំណត់ត្រារបស់យើងទេ',
    'details_not_valid' => 'ព័ត៌មានលម្អិតដែលបានបញ្ចូលមិនត្រឹមត្រូវទេ។ សូមប្រាកដថាអ្នកបំពេញគ្រប់ប្រអប់ទាំងអស់ ឬពិនិត្យមើលចន្លោះទំនេរ',
    'no_data_in_system' => 'បច្ចុប្បន្នអ្នកមិនមានទិន្នន័យនៅក្នុងប្រព័ន្ធទេ',
    'hospital_name' => 'មន្ទីរពេទ្យបង្អែក Murang\'a',
    
    'replied_appointments' => 'ការណាត់ជួបដែលបានឆ្លើយតប',
    'your_data' => 'ទិន្នន័យរបស់អ្នក',
    'sent_appointments' => 'ការណាត់ជួបដែលបានផ្ញើ',
    'replies' => 'ការឆ្លើយតប',
];

// Common validation / form messages (Khmer)
$translations_km['password_min_length'] = 'ពាក្យសម្ងាត់ថ្មីត្រូវមានយ៉ាងតិច 5 តួអក្សរ';
$translations_km['passwords_do_not_match'] = 'ពាក្យសម្ងាត់មិនត្រូវគ្នាទេ';
$translations_km['phone_must_be_10'] = 'លេខទូរស័ព្ទត្រូវមាន 10 តួ';
$translations_km['invalid_email_format'] = 'អ៊ីមែលមិនមានទ្រង់ទ្រាយត្រឹមត្រូវ។ ឧទាហរណ៍: example@example.com';
$translations_km['login'] = 'ចូលប្រើប្រាស់';
$translations_km['sent_requests'] = 'សំណើដែលបានផ្ញើ';
$translations_km['doctor_replies'] = 'ការឆ្លើយតបពីគ្រូពេទ្យ';
$translations_km['patient_data_title'] = 'ទិន្នន័យអ្នកជំងឺ';
$translations_km['patient_data_desc'] = 'នេះជាទិន្នន័យរបស់អ្នក';
$translations_km['patient_data'] = 'ទិន្នន័យអ្នកជំងឺ';
$translations_km['this_is_your_data'] = 'នេះគឺជាទិន្នន័យរបស់អ្នក';
$translations_km['outbreaks_title'] = 'ការផ្ទុះជំងឺ';
$translations_km['outbreaks_desc'] = 'ការផ្ទុះដែលមានក្នុងប្រព័ន្ធ';
$translations_km['reports_title'] = 'របាយការណ៍ HIV';
$translations_km['hiv_reports'] = 'របាយការណ៍ HIV';
$translations_km['reports_desc'] = 'របាយការណ៍និងការសង្ខេបអំពីករណី HIV';
$translations_km['reply_appointment_title'] = 'ឆ្លើយតបការណាត់ជួប';
$translations_km['profile_title'] = 'ប្រវត្តិរូប';
$translations_km['print_title'] = 'បោះពុម្ព';
$translations_km['p_sent_title'] = 'សំណើដែលបានផ្ញើ';
$translations_km['p_reply_title'] = 'ការឆ្លើយតបពីគ្រូពេទ្យ';
$translations_km['new_patient_title'] = 'អ្នកជំងឺថ្មី';
$translations_km['change_password_title'] = 'ផ្លាស់ប្តូរពាក្យសម្ងាត់';
$translations_km['reply_appointment_desc'] = 'ឆ្លើយតបការណាត់ជួប';
$translations_km['reply_appointment_button'] = 'ឆ្លើយតប';
$translations_km['print_desc'] = 'បោះពុម្ពបង្កាន់ដៃទទួលថាសម្រាប់ការទទួលថ្នាំ';
$translations_km['p_sent_desc'] = 'មើលការណាត់ជួបដែលអ្នកបានផ្ញើ';
$translations_km['p_reply_desc'] = 'មើលការណាត់ជួបដែលបានឆ្លើយតប';
$translations_km['new_patient_desc'] = 'អ្នកជំងឺថ្មី';
$translations_km['submit_number'] = 'ដាក់ស្នើលេខ';
$translations_km['new_patient_link'] = 'អ្នកជំងឺថ្មី';
$translations_km['change_password_desc'] = 'ផ្លាស់ប្តូរពាក្យសម្ងាត់គណនីរបស់អ្នក';
$translations_km['old_password'] = 'ពាក្យសម្ងាត់ចាស់';
$translations_km['new_password'] = 'ពាក្យសម្ងាត់ថ្មី';
$translations_km['confirm_password'] = 'ផ្ទៀងផ្ទាត់ពាក្យសម្ងាត់';

$translations_km_add = [
    'must_be_logged_in' => 'អ្នកត្រូវតែចូលប្រើប្រាស់',
    'must_be_logged_in_action' => 'អ្នកត្រូវតែចូលប្រើប្រាស់ដើម្បីបញ្ចប់សកម្មភាពនេះ',
    'please_enter_message' => 'សូមបញ្ចូលសារ',
    'birth_age_mismatch' => 'អ្នកបានបញ្ជាក់ថាអ្នកជំងឺបានកើតនៅ %s ដូច្នេះពួកគេមិនអាចមានអាយុ %s ឆ្នាំ; អាយុត្រឹមត្រូវគឺ %s ឆ្នាំ។ (%s - %s = %s ឆ្នាំ). សូមកែព័ត៌មាន'
];

// Merge base + additional keys to ensure both sets exist before selecting
$translations_en = array_merge($translations_en, $translations_en_add);
$translations_km = array_merge($translations_km, $translations_km_add);

// Choose translation set
$t = ($lang === 'km') ? $translations_km : $translations_en;

function t($key) {
    global $t;
    return isset($t[$key]) ? $t[$key] : $key;
}

function translate($key) {
    return t($key);
}

function getCurrentLanguage() {
    return isset($_SESSION['language']) ? $_SESSION['language'] : 'en';
}

function setLanguage($lang) {
    if (in_array($lang, ['en', 'km'])) {
        $_SESSION['language'] = $lang;
        return true;
    }
    return false;
}
?>