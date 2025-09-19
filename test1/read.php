<?php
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



    $sql= "SELECT first_name, last_name, user_email, password, employye_id, phone_number,hire_date, date_of_birth, department, gender";
    $result = $conn->query($sql);
    if($result->num_rows > 0) {

        echo "<h2>Employee Records</h2>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Department</th><th>Job Title</th></tr>";
        while($row = $result->fetch_assoc() ) {
            echo "<tr>";
            echo $row["first_name"].  "". $row["last_name"]. "". $row["email"]. "".$row["password"]. "".$row["employee_id"]. "".$row["phone_number"]. "". $row["hire_date"]. "".$row["date_of_birth"]. "". $row["department"]. "". $row["gender"];
        } "<br>";

    } else {
        echo "no results";
    }
}
?>