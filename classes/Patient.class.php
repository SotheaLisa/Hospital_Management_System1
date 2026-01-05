<?php 

class Patient{
    public static function add($name, $location, $age, $gender, $phone, $dateOfBirth, $diagnosis, $prescriptions, $doctor, $number, $condition){
        
        if($name == "" || $location == "" || $age == "" || $gender == "" || $phone == "" || $dateOfBirth == "" || $diagnosis == "" || $prescriptions == "" || $condition == ""){
            Messages::error(t('all_fields_required'));
            return; 
        }
        
        if(strlen($phone) != 10){
            Messages::error(t('phone_format_error'));
            return;
        }
        
        // FIX: Replaced deprecated strftime with simple date()
        $today = date("d-m-Y");
        $todayData = explode("-", $today);

        $dataYear = explode("-", $dateOfBirth); 
        $correctAge = (int) $todayData[2] -  $dataYear[0];
        
        $correctDateOfBirth = $dataYear[2]." - ".$dataYear[1]." - ".$dataYear[0];
        
        if($age != $correctAge){
            Messages::error(sprintf(t('birth_age_mismatch'), $correctDateOfBirth, $age, $correctAge, $todayData[2], $dataYear[0], $correctAge));
            return; 
        }
        
        $time = time(); 
        
        $patientToken = md5(uniqid().time().unixtojd().$name.$age.$phone); 
        
        $diagnosis = str_replace("\n", "<br />", $diagnosis); 
        $prescriptions = str_replace("\n", "<br />", $prescriptions);
        
        Db::insert("patients", 
                array("name", "location", "age", "gender", "phone", "dateOfBirth", "cTime", "diagnosis", "prescription", "token", "doctor", "number", "pcondition"), 
                array($name, $location, $correctAge, $gender, $phone, $correctDateOfBirth, $time, $diagnosis, $prescriptions, $patientToken, $doctor, $number, $condition )
        ); 
        
        Config::redir("print.php?patient=$patientToken"); 
        
    }
    
    public static function get($token, $field){
        $query = Db::fetch("patients", "$field", "token = ? ", $token, "", "", ""); 
        if(Db::count($query)){
            $data = Db::num($query); 
            return $data[0];
        }
        
        Messages::error(t('invalid_patient_token'));
    }
    
    public static function getP($number, $field){
        $query = Db::fetch("patients", "$field", "number = ? ", $number, "", "", 1); 
        if(Db::count($query)){
            $data = Db::num($query); 
            return $data[0];
        }
        
        Messages::error(t('invalid_patient_token'));
    }
    
    public static function printP($token){
        $name = self::get($token, "name");
        $location = self::get($token, "location"); 
        $age = self::get($token, "age"); 
        $phone = self::get($token, "phone"); 
        $dateOfBirth = self::get($token, "dateOfBirth"); 
        $time = self::get($token, "cTime"); 
        $diagnosis = self::get($token, "diagnosis"); 
        $prescription = self::get($token, "prescription");

        // FIX: Wrap $time in strtotime to prevent TypeError
        $date = date("d/m/Y", strtotime($time));


        $doctor = self::get($token, "doctor");
        $number = self::get($token, "number");
        
        echo "
            <div class='badge-header print-p-data' style='cursor: pointer;'>Print</div>
            <div class='print-data'>
                <div class='form-holder' style='background:#fff;'>
                    
                    <div class='row'>
                        <div class='col-md-7 p-data'><div class='p-date'>$date</div></div>
                        <div class='col-md-5 p-data'>
                            <div><strong>Patient No:</strong> <span>$number</span></div>
                            <div><strong>Name:</strong> <span>$name</span></div>
                            <div><strong>Age:</strong> <span>$age</span></div>
                            <div><strong>Contact:</strong> <span>$phone</span></div>
                            <div><strong>Location:</strong> <span>$location</span></div>
                        </div>
                    </div><br /> 
                    
                    <div class='row'>
                        <div class='col-md-7 p-ref'>
                            <div>DETAILS</div>
                            $diagnosis
                        </div>
                        
                    </div>
                    
                    <div class='row'>
                        <div class='col-md-7 p-ref'>
                            <div>PRESCRIPTIONS</div>
                            $prescription
                        </div>
                        
                    </div><br />
                    
                    <div class='row'>
                        <div class='col-md-7'>Murang'a Referral Hospital</div>
                        <div class='col-md-5'>
                            <strong>Served By: </strong> <span class='service-name'> ".User::get($doctor, "firstName")." ".User::get($doctor, "secondName")."</span> <span class='service-title'><i>".User::get($doctor, "role")."</i></span>
                        </div>
                        
                    </div>
                    
                </div> 
            </div> 
        ";
    }
    
   public static function patientsBooks(){
    
    $query = Db::fetch("patients", "", "", "", "id DESC", "", ""); 
    
    if(Db::count($query)){
        $recordCount = Db::count($query);
        
        // Display record count badge
        echo "<div class='records-badge' style='margin-bottom: 20px;'>
                <span class='badge badge-primary' style='font-size: 18px; padding: 15px 30px; border-radius: 25px; background: #2196F3; color: #fff;'>
                    $recordCount " . t('records') . "
                </span>
              </div>"; 
        
        // Start table
        echo "<div class='table-responsive'>
                <table class='table table-striped table-bordered' style='background: #fff;'>";
        
        // Table header with translations
        echo "
                <thead style='background: #f8f9fa;'>
                    <tr>
                        <th>" . t('name') . "</th>
                        <th>" . t('location') . "</th>
                        <th>" . t('age') . "</th>
                        <th>" . t('attended') . "</th>
                        <th>" . t('doctor') . "</th>
                        <th>" . t('print') . "</th>
                    </tr>
                </thead>
                <tbody>
        "; 
        
        // Table rows - Keep patient names in their original form (don't translate names)
        while($data = Db::assoc($query)){
            $token = $data['token'];
            $name = htmlspecialchars(self::get($token, "name"));
            $location = htmlspecialchars(self::get($token, "location")); 
            $age = htmlspecialchars(self::get($token, "age")); 
            $time = self::get($token, "cTime"); 
            
            // Fix: Handle time conversion properly
            $date = is_numeric($time) ? date("d/m/Y", $time) : date("d/m/Y", strtotime($time));
            
            $doctor = self::get($token, "doctor");
            $docFirstName = User::get($doctor, "firstName");
            $docSecondName = User::get($doctor, "secondName");
            $docName = htmlspecialchars($docFirstName . " " . $docSecondName);
            
            echo "
                <tr>
                    <td>$name</td>
                    <td>$location</td>
                    <td>$age</td>
                    <td>$date</td>
                    <td>$docName</td>
                    <td>
                        <a href='print.php?patient=$token' class='btn btn-sm btn-info'>
                            " . t('print') . "
                        </a>
                    </td>
                </tr>
            "; 
        }
        
        echo "</tbody></table></div>";
        
    } else {
        echo "<div class='alert alert-info'>" . t('no_records_moment') . "</div>"; 
    }
}
    
    public static function checkPatient($number){
        $query = Db::fetch("patients", "", "number =? ", $number, "", "", 1); 
        if(!Db::count($query)){
            Messages::error(t('patient_number_not_exist'));
            return;
        }
        
        if($number == "" || strpos($number, " ") === true ){
            Messages::error(t('must_provide_number'));
            return;
        }
        
        // user basic details
        $data = Db::assoc($query);
        
        $name = $data['name']; 
        $location = $data['location'];
        $age = $data['age']; 
        $phone = $data['phone'];
        $dateOfBirth = $data['dateOfBirth'];
        $gender = $data['gender']; 
        
        Config::redir("add-patient.php?p-number=$number&name=$name&location=$location&age=$age&phone=$phone&dateOfBirth=$dateOfBirth&gender=$gender");
        
    }
    
    public static function authorize($phone, $number){
        $query = Db::fetch("patients", "", "phone = ? AND number = ? ", array($phone, $number), "", "", 1); 
        if(!Db::count($query)){
            Messages::error(t('details_not_match'));
            return; 
        }
        
        if($phone == "" || $number == "" || strpos($phone, " ") === true || strpos($number, " ")  == true ){
            Messages::error(t('details_not_valid'));
            return; 
        }
        
        @session_start();
        
        $_SESSION['patient'] = $number;
        
        Config::redir("patient-data.php");
        
    }
    
    public static function getPatientData($patient){
        $query = Db::fetch("patients", "", "number = ? ", "$patient", "", "", ""); 
        if(!Db::count($query)){
            Messages::info(t('no_data_in_system'));
            return; 
        }
        
        Table::start();
        
        $heading = array("Name", "Location", "Age", "Phone", "Date of Birth", "Served On:", "Diagnosis", "Prescriptions", "Served By", "Print");
        Table::header($heading); 
        
        while($data = Db::assoc($query)){
            $token = $data['token']; 
            $name = self::get($token, "name");
            $location = self::get($token, "location"); 
            $age = self::get($token, "age"); 
            $phone = self::get($token, "phone"); 
            $dateOfBirth = self::get($token, "dateOfBirth"); 
            $time = self::get($token, "cTime"); 
            $diagnosis = self::get($token, "diagnosis"); 
            $prescription = self::get($token, "prescription");

            // FIX: Added strtotime here as well
            $date = date("d/m/Y", strtotime($time));


            $doctor = self::get($token, "doctor");
            
            $doctorFirstName = User::get($doctor, "firstName"); 
            $doctorSecondName = User::get($doctor, "secondName");
            $servedBy = "Served by $doctorFirstName $doctorSecondName";
            Table::body(array($name, $location, $age, $phone, $dateOfBirth, $date, $diagnosis, $prescription, $servedBy, "<a href='print.php?patient=$token'>Print & Download</a>"));
            
        }
        Table::close();
        
    }
    
    public static  function isPatientIn(){
        if(isset($_SESSION['patient'])){
            return true; 
        }
        return; 
    }
    
}
?>