<?php
//Show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_data.php';
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $firstname= isset($_POST["first_name"]) ? $_POST["first_name"]: '';
    $lastname= isset($_POST["last_name"]) ? $_POST["last_name"]: '';
    $email= isset($_POST["user_name"])? $_POST["user_email"]: '';
    $password= isset($_POST["password"]) ? $_POST["password"]: ''; 
    $employeeid= isset($_POST["employee_id"]) ? $_POST["employee_id"]: '';
    $phonenumber= isset($_POST["phone_number"]) ? $_POST["phone_number"]: '';
    $hiredate=isset($_POST["hire_date"]) ? $_POST["hire_date"]: '';
    $dot= isset($_POST["date_of_birth"]) ? $_POST["date_of_birth"]: '';
    $department= isset($_POST["department"]) ? $_POST["department"]: '';
    $gender= isset($_POST["gender"]) ? $_POST["gender"]: '';
    $job_title= isset($_POST['job_title']) ? $_POST["job_title"]: '';


    //using prepared stetement to prevent sql injection
    $sql = "UPDATE organization set(first_name, last_name, user_email, password, phone_number, hire_date, date_of_birth, department, gender, job_title) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssi", $first_name, $last_name, $password,  $user_email, $phone_number, $hire_date, $date_of_birth, $department, $gender,  $job_title);

    if ($stmt->execute()) {
        echo "New record created successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // $stmt->close();
}
$stmt->close();

$conn->close();




?>