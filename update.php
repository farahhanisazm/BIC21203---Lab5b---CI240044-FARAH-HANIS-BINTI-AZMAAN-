
<?php
require_once "session.php";
include "db.php";

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$matric = $_GET["matric"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        die("Invalid request.");
    }

    $name = trim($_POST["name"]);
    $role = $_POST["role"];

    if ($name == "" || !in_array($role, ["student", "lecturer"])) {
        die("Invalid user details.");
    }

    $sql = "UPDATE users SET name = ?, role = ?
            WHERE matric = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $role, $matric);
    mysqli_stmt_execute($stmt);

    if ($matric == $_SESSION["matric"]) {
        $_SESSION["name"] = $name;
        $_SESSION["role"] = $role;
    }

    header("Location: index.php");
    exit();
}

$sql = "SELECT matric, name, role FROM users WHERE matric = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>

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

        .cancel {
            display: block;
            text-align: center;
            background-color: #f8bbd0;
            color: black;
            padding: 12px;
            margin-top: 10px;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Update User</h2>

    <form method="POST">

        <input type="hidden" name="csrf"
               value="<?php echo $_SESSION['csrf']; ?>">

        <label>Matric Number:</label>
        <input type="text"
               value="<?php echo htmlspecialchars($user['matric']); ?>"
               readonly>

        <label>Name:</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($user['name']); ?>"
               maxlength="100" required>

        <label>Role:</label>

        <select name="role" required>

            <option value="student"
                <?php if ($user["role"] == "student") echo "selected"; ?>>
                Student
            </option>

            <option value="lecturer"
                <?php if ($user["role"] == "lecturer") echo "selected"; ?>>
                Lecturer
            </option>

        </select>

        <button type="submit">Update</button>

        <a href="index.php" class="cancel">Cancel</a>

    </form>

</div>

</body>
</html>
