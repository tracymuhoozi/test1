<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="data.php" method="POST">
        <form action="delete.php" method="POST">
            <form action="read.php" method="POST">
                <form action="modify.php" method="POST">


                    <label for="first_name">first_name</label><br>
                    <input type="text" name="first_name"><br>



                    <label for="last _name">last_name</label><br>
                    <input type="text" name="last_name"><br>



                    <label for="employee id">employee_iD</label><br>
                    <input type="number" name="employee_id"><br>



                    <label for="user_email">email</label><br>
                    <input type="email" name="user_email"><br>



                    <label for="phone_number">phone number</label><br>
                    <input type="tel" name="phone_number"><br>

                    <label for="hire_date">hire date</label><br>
                    <input type="date" name="hire_date"><br>

                    <label for="date_of_birth">date of birth</label><br>
                    <input type="date" name="date_of_birth"><br>

                    <label for="department">department</label><br>
                    <input type="text" name="department"><br>

                    <label for="password">password</label><br>
                    <input type="text" name="password"><br>

                    <label for="job_title">job_title</label><br>
                    <input type="text" name="job_title"><br>


                    <label for="male"></label><br>
                    <input type="radio" id="male" name="gender" value="male" required>male

                    </label><br>

                    <label for="female"></label><br>
                    <input type="radio" id="female" name="gender" value="female" required>female

                    </label><br>


                    <input type="submit" value="submit">

                </form>
            </form>
        </form>
    </form>

</body>

</html>