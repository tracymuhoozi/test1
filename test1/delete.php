<?php
// Show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

//connect to data base
include 'db_data.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){
    // $firstname= isset($_POST["first_name"]) ? $_POST["first_name"]: '';
    // $lastname= isset($_POST["last_name"]) ? $_POST["last_name"]: '';
    // $email= isset($_POST["user_name"])? $_POST["user_email"]: '';
    // $password= isset($_POST["password"]) ? $_POST["password"]: ''; 
    $employeeid= isset($_POST["employee_id"]) ? $_POST["employee_id"]: '';
    // $phonenumber= isset($_POST["phone_number"]) ? $_POST["phone_number"]: '';
    // $hiredate=isset($_POST["hire_date"]) ? $_POST["hire_date"]: '';
    // $dot= isset($_POST["date_of_birth"]) ? $_POST["date_of_birth"]: '';
    // $department= isset($_POST["department"]) ? $_POST["department"]: '';
    // $gender= isset($_POST["gender"]) ? $_POST["gender"]: '';
    // $job_title= isset($_POST['job_title']) ? $_POST["job_title"]: '';

    //Delete with prepared statement
    $sql = "DELETE FROM organization WHERE employee_id=?";
    $stmt = $conn->prepare($sql);

    if ($stmt ===false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $employeeid);

    if ($stmt->execute()) {
        echo "Record deleted successfully!";
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $stmt->close();
    $conn->close();

}



?>