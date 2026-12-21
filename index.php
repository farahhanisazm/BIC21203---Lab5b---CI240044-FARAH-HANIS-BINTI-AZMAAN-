
<?php
require_once "session.php";
include "db.php";

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User List</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fce4ec;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: black;
            color: pink;
        }

        tr:nth-child(even) {
            background-color: #fff5f8;
        }

        .update, .delete, .logout {
            display: inline-block;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .update {
            background-color: black;
            color: pink;
        }

        .delete {
            background-color: #dc3545;
            color: white;
        }

        .logout {
            background-color: black;
            color: pink;
            padding: 12px 20px;
        }

        .logout-container {
            text-align: center;
            margin-top: 25px;
        }
    </style>
</head>

<body>

    <h2>Registered Users</h2>

    <p>
        Welcome,
        <strong>
            <?php echo htmlspecialchars($_SESSION["name"] ?? "User"); ?>
        </strong>
    </p>

    <table>
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td>
                <?php echo htmlspecialchars($row["matric"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["name"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["role"]); ?>
            </td>

            <td>
                <a class="update"
                   href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">
                    Update
                </a>

                <form action="delete.php" method="POST"
                      style="display: inline;"
                      onsubmit="return confirm('Are you sure you want to delete this user?');">

                    <input type="hidden" name="matric"
                           value="<?php echo htmlspecialchars($row["matric"]); ?>">

                    <input type="hidden" name="csrf"
                           value="<?php echo $_SESSION["csrf"]; ?>">

                    <button type="submit" class="delete">
                        Delete
                    </button>

                </form>
            </td>
        </tr>

        <?php } ?>

    </table>

    <div class="logout-container">
        <a href="logout.php" class="logout">Logout</a>
    </div>

</body>
</html>
