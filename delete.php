
<?php
require_once "session.php";
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = $_POST["matric"] ?? "";
    $token = $_POST["csrf"] ?? "";

    if (empty($_SESSION["csrf"]) ||
        !hash_equals($_SESSION["csrf"], $token)) {

        die("Invalid request. Please refresh the user list.
             <a href='index.php'>Go Back</a>");
    }

    if (empty($matric)) {
        die("Matric number not found.");
    }

    if ($matric == $_SESSION["matric"]) {
        die("You cannot delete your own account.
             <a href='index.php'>Go Back</a>");
    }

    $sql = "DELETE FROM users WHERE matric = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: index.php");
exit();
?>
