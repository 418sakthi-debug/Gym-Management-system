<?php
session_start();
include "db.php";
/*
 * User must be logged in
 */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];
/*
 * Get member ID from URL
 */
if (!isset($_GET['id'])) {
    die("Member ID not provided.");
}
$member_id = $_GET['id'];
/*
 * IMPORTANT:
 *
 * We search using BOTH:
 *
 * member_id
 * AND
 * user_id
 *
 * This prevents one user from editing
 * another user's member record.
 */
$stmt = $conn->prepare(
    "SELECT *
     FROM members
     WHERE member_id = ?
     AND user_id = ?"
);
$stmt->bind_param(
    "si",
    $member_id,
    $user_id
);
$stmt->execute();
$result = $stmt->get_result();
/*
 * Member does not belong to this user
 */
if ($result->num_rows != 1) {
    $stmt->close();
    $conn->close();
    die(
        "<h2>Access Denied</h2>
        <p>You are not allowed to edit this member.</p>
        <a href='dashboard.php'>Go to Dashboard</a>"
    );
}
$member = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit My Details</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f8f5;
        }
        .form-box {
            width: 500px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #aaa;
        }
        h2 {
            text-align: center;
            color: #116c4a;
        }
        label {
            display: block;
            margin-top: 12px;
           font-weight: bold;
        }
        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        textarea {
            height: 80px;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            background: #116c4a;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .links {
            text-align: center;
            margin-top: 20px;
        }
        .links a {
            color: #116c4a;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="form-box">
    <h2>Edit My Details</h2>
    <form action="update.php" method="POST">
        <!-- Member ID cannot be changed -->
        <label>Member ID</label>
        <input
            type="text"
            value="<?php echo htmlspecialchars($member['member_id']); ?>"
            readonly
        >
        <input
            type="hidden"
            name="member_id"
            value="<?php echo htmlspecialchars($member['member_id']); ?>"
        >
        <label>Member Name</label>
        <input
            type="text"
            name="member_name"
            value="<?php echo htmlspecialchars($member['member_name']); ?>"
            required
        >
        <label>Date of Birth</label>
        <input
            type="date"
            name="dob"
            value="<?php echo htmlspecialchars($member['dob']); ?>"
            required
        >
        <label>Gender</label>
        <select name="gender" required>
            <option value="Male"
                <?php if ($member['gender'] == "Male") echo "selected"; ?>>
                Male
            </option>
            <option value="Female"
                <?php if ($member['gender'] == "Female") echo "selected"; ?>>
                Female
            </option>
            <option value="Other"
                <?php if ($member['gender'] == "Other") echo "selected"; ?>>
                Other
            </option>
        </select>
        <label>Age</label>
        <input
            type="number"
            name="age"
            value="<?php echo htmlspecialchars($member['age']); ?>"
            min="1"
            max="100"
            required
        >
        <label>Membership Type</label>
        <select name="membership_type" required>
            <option value="Monthly"
                <?php if ($member['membership_type'] == "Monthly") echo "selected"; ?>>
                Monthly
            </option>
            <option value="Quarterly"
                <?php if ($member['membership_type'] == "Quarterly") echo "selected"; ?>>
                Quarterly
            </option>
            <option value="Half-Yearly"
                <?php if ($member['membership_type'] == "Half-Yearly") echo "selected"; ?>>
                Half-Yearly
            </option>
            <option value="Yearly"
                <?php if ($member['membership_type'] == "Yearly") echo "selected"; ?>>
                Yearly
            </option>
        </select>
        <label>Joining Date</label>
        <input
            type="date"
            name="joining_date"
            value="<?php echo htmlspecialchars($member['joining_date']); ?>"
            required
        >
        <label>Trainer Name</label>
        <input
            type="text"
            name="trainer_name"
            value="<?php echo htmlspecialchars($member['trainer_name']); ?>"
            required
        >
        <label>Duration (Months)</label>
        <input
            type="number"
            name="duration"
            value="<?php echo htmlspecialchars($member['duration']); ?>"
            min="1"
            required
        >
        <label>Fee</label>
        <input
            type="number"
            name="fee"
            value="<?php echo htmlspecialchars($member['fee']); ?>"
            min="0"
            step="0.01"
            required
        >
        <label>Address</label>
        <textarea
            name="address"
            required
        ><?php echo htmlspecialchars($member['address']); ?></textarea>
        <button type="submit">
            Update My Details
        </button>
    </form>
    <div class="links">
        <p>
            <a href="dashboard.php">
                Back to Dashboard
            </a>
        </p>
        <p>
            <a href="logout.php">
                Logout
            </a>
        </p>
    </div>
</div>
</body>
</html>
<?php
$conn->close();
?>
