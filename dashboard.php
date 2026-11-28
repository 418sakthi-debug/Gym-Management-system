<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
include "db.php";
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
/* Get only the logged-in user's member details */
$stmt = $conn->prepare(
    "SELECT *
     FROM members
     WHERE user_id = ?"
);
if (!$stmt) {
    die("Prepare Error: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Member Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f8f5;
            margin: 0;
        }
        .container {
            width: 90%;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #aaa;
        }
        h2 {
            color: #116c4a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #116c4a;
            color: white;
        }
        a {
            color: #116c4a;
            font-weight: bold;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .logout {
            float: right;
            color: red;
        }
        .delete {
            color: red;
        }
        .buttons {
            margin-top: 25px;
            line-height: 2.5;
        }
    </style>
</head>
<body>
<div class="container">
    <a class="logout" href="logout.php">
        Logout
    </a>
    <h2>
        Welcome, <?php echo htmlspecialchars($username); ?>
    </h2>
    <?php
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
    ?>
    <table>
        <tr>
            <th>Member ID</th>
            <td><?php echo htmlspecialchars($row['member_id']); ?></td>
        </tr>
        <tr>
            <th>Member Name</th>
            <td><?php echo htmlspecialchars($row['member_name']); ?></td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td><?php echo htmlspecialchars($row['dob']); ?></td>
        </tr>
        <tr>
            <th>Gender</th>
            <td><?php echo htmlspecialchars($row['gender']); ?></td>
        </tr>
        <tr>
            <th>Age</th>
            <td><?php echo htmlspecialchars($row['age']); ?></td>
        </tr>
        <tr>
            <th>Membership</th>
            <td><?php echo htmlspecialchars($row['membership_type']); ?></td>
        </tr>
        <tr>
            <th>Joining Date</th>
            <td><?php echo htmlspecialchars($row['joining_date']); ?></td>
        </tr>
        <tr>
            <th>Trainer</th>
            <td><?php echo htmlspecialchars($row['trainer_name']); ?></td>
        </tr>
        <tr>
            <th>Duration</th>
            <td><?php echo htmlspecialchars($row['duration']); ?></td>
        </tr>
        <tr>
            <th>Fee</th>
            <td><?php echo htmlspecialchars($row['fee']); ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?php echo htmlspecialchars($row['address']); ?></td>
        </tr>
    </table>
    <div class="buttons">
        <a href="edit.php?id=<?php echo urlencode($row['member_id']); ?>">
            Edit My Details
        </a>
        <br>
        <a href="search.php">
            View My Details
        </a>
        <br>
        <a
            class="delete"
            href="delete.php?id=<?php echo urlencode($row['member_id']); ?>"
            onclick="return confirm('Are you sure you want to delete your member details?');"
        >
            Delete My Details
        </a>
        <br>
        <a href="logout.php">
            Logout
        </a>
    </div>
    <?php
    } else {
    ?>
        <p>
            Your member details have not been added yet.
        </p>
        <div class="buttons">
            <a href="member.html">
                Add My Details
            </a>
            <br>
            <a href="logout.php">
                Logout
            </a>
        </div>
    <?php
    }
    ?>
</div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
