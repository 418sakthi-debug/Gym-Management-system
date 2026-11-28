<?php
session_start();
include "db.php";
/* Check login */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];
/*
 * Get ONLY the logged-in user's member details
 */
$stmt = $conn->prepare(
    "SELECT *
     FROM members
     WHERE user_id = ?"
);
if (!$stmt) {
    die(
        "Prepare Error: " .
        $conn->error
    );
}
$stmt->bind_param(
    "i",
  $user_id
);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Member Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f8f5;
            margin: 0;
        }
        .container {
            width: 95%;
            margin: 30px auto;
            background: white;
            padding: 25px;
            box-shadow: 0 0 10px #aaa;
            border-radius: 10px;
        }
        h2 {
            text-align: center;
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
            text-align: center;
        }
        th {
            background: #116c4a;
            color: white;
        }
        a {
            text-decoration: none;
            font-weight: bold;
        }
        .edit {
            color: #116c4a;
        }
        .delete {
            color: red;
        }
        .links {
            margin-top: 25px;
        }
        .links a {
            color: #116c4a;
            margin-right: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>My Member Details</h2>
    <table>
        <tr>
            <th>Member ID</th>
            <th>Name</th>
            <th>DOB</th>
            <th>Gender</th>
            <th>Age</th>
            <th>Membership</th>
            <th>Joining Date</th>
            <th>Trainer</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
        <trd
            <td>
                <?php
                echo htmlspecialchars($row['member_id']);
                ?>
            </td>
            <td>
                <?php
                echo htmlspecialchars($row['member_name']);
                ?>
            </td>
            <td>
                <?php
                echo htmlspecialchars($row['dob']);
                ?>
            </td>
            <td>
                <?php
                echo htmlspecialchars($row['gender']);
                ?>
            </td>
            <td>
                <?php
                echo htmlspecialchars($row['age']);
                ?>
            </td>
            <td>
                <?php
                echo htmlspecialchars($row['membership_type']);
                ?>
            </td>
            <td>
                <?php
                echo htmlspecialchars($row['joining_date']);
                ?>
            </td>
            <td>
                <?php
                echo htmlspecialchars($row['trainer_name']);
                ?>
            </td>
            <td>
                <?php
                echo htmlspecialchars($row['duration']);
                ?>
            </td>
            <td>
                <?php
                echo htmlspecialchars($row['fee']);
                ?>
            </td>
            <td>
                <?php
                echo htmlspecialchars($row['address']);
                ?>
            </td>
            <td>
                <a
                    class="edit"
                    href="edit.php?id=<?php echo urlencode($row['member_id']); ?>"
                >
                    Edit
                </a>
                |
                <a
                    class="delete"
                    href="delete.php?id=<?php echo urlencode($row['member_id']); ?>"
                    onclick="return confirm('Are you sure you want to delete your member details?');"
                >
                    Delete
                </a>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="12">
                No member details found.
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
    <div class="links">
        <a href="dashboard.php">
            My Dashboard
        </a>
        <a href="member.html">
            Add Member Details
        </a>
        <a href="logout.php">
            Logout
        </a>
    </div>
</div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
