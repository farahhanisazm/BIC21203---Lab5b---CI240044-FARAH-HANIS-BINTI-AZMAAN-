
<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = $_POST["matric"];
    $name = $_POST["name"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    $sql = "INSERT INTO users (matric, name, password, role)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssss", $matric, $name, $password, $role
    );

    try {
        mysqli_stmt_execute($stmt);
        $message = "Registration successful!";
    } catch (mysqli_sql_exception $e) {
        $message = "Registration failed. Please check your details.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fce4ec;
        }

        .container {
            width: 350px;
            margin: 50px auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: black;
            color: pink;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .message {
            text-align: center;
                }
                .login-btn {
            display: block;
            text-align: center;
            background-color: #f8bbd0;
            color: black;
            padding: 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .login-btn:hover {
            background-color: #f48fb1;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>User Registration</h2>

    <form method="POST">

        <label>Matric Number:</label>
        <input type="text" name="matric" maxlength="10" required>

        <label>Name:</label>
        <input type="text" name="name" maxlength="100" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">Student</option>
            <option value="lecturer">Lecturer</option>
        </select>

        <button type="submit">Register</button>

    </form>

    </form>

    <p class="message"><?php echo $message; ?></p>

    <p style="text-align: center;">
        Already have an account?
    </p>

    <a href="login.php" class="login-btn">Login</a>

</div>

</body>
</html>
