<?php
// include 'db_data.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $firstname= isset($_POST["first_name"]) ? $_POST["first_name"]: '';
    $lastname= isset($_POST["last_name"]) ? $_POST["last_name"]: '';
    $email= isset($_POST["user_email"])? $_POST["user_email"]: '';
    $password= isset($_POST["password"]) ? $_POST["password"]: ''; 
    $employeeid= isset($_POST["employee_id"]) ? $_POST["employee_id"]: '';
    $phonenumber= isset($_POST["phone_number"]) ? $_POST["phone_number"]: '';
    $hiredate=isset($_POST["hire_date"]) ? $_POST["hire_date"]: '';
    $dot= isset($_POST["date_of_birth"]) ? $_POST["date_of_birth"]: '';
    $department= isset($_POST["department"]) ? $_POST["department"]: '';
    $gender= isset($_POST["gender"]) ? $_POST["gender"]: '';

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "company";
    $conn  = new mysqli($servername,$username,$password,$dbname);


    if ($conn->connect_error) {
        die("CONNECTION FAILED: ".$conn->connect_error);
    } 
    echo "connected successfully";

    $sql = "INSERT INTO organization (first_name, last_name, email, password, employee_id, phone_number,hire_date,date_of_birth, department, gender) VALUES ('$firstname','$lastname', '$email', '$password', '$employeeid', '$phonenumber', '$hiredate', '$dot', '$department', '$gender')";

    if ($conn->query($sql) === TRUE) {
        echo "Recorded";

}else{
    echo "Error";
}   

//     $stmt = $conn->prepare("INSERT INTO details (first_name, last_name, user_email, password, employee_id, phone_number, hire_date, date_of_birth, department, gender) 
//                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

// $stmt->bind_param("ssssssssss", $firstname, $lastname, $email, $password, $employeeid, $phonenumber, $hiredate, $dot, $department, $gender);

// if ($stmt->execute()) {
//     echo "Recorded";
// } else {
//     echo "Error: " . $stmt->error;
// }

$conn->close(); 

} else {
    echo "not submitted";
}



    
?>