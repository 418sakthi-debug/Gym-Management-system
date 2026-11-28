<?php
session_start();
include "db.php";
/* Check login */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_name = $_POST['member_name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $membership_type = $_POST['membership_type'];
    $joining_date = $_POST['joining_date'];
    $trainer_name = $_POST['trainer_name'];
    $duration = $_POST['duration'];
    $fee = $_POST['fee'];
    $address = $_POST['address'];
    /* Check whether this account already has a member */
    $check = $conn->prepare(
        "SELECT member_id
         FROM members
         WHERE user_id = ?"
    );
    if (!$check) {
        die("Prepare Error: " . $conn->error);
    }
    $check->bind_param("i", $user_id);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $check->close();
        $conn->close();
        die(
            "Member details already exist for this account.
            <br><br>
            <a href='dashboard.php'>Go to Dashboard</a>"
        );
    }
    $check->close();
    /* Generate next Member ID */
    $result = $conn->query("
        SELECT MAX(
            CAST(SUBSTRING(member_id, 2) AS UNSIGNED)
        ) AS max_number
        FROM members
        WHERE member_id LIKE 'M%'
    ");
    if (!$result) {
        die(
            "ID Generation Error: " .
            $conn->error
        );
    }
    $row = $result->fetch_assoc();
    if ($row['max_number'] === NULL) {
        $number = 1;
    } else {
        $number = $row['max_number'] + 1;
    }
    $member_id =
        "M" .
        str_pad(
            $number,
            3,
            "0",
            STR_PAD_LEFT
        );
    /* Insert member */
    $sql = "INSERT INTO members
    (
        member_id,
        member_name,
        dob,
        gender,
        age,
        membership_type,
        joining_date,
        trainer_name,
        duration,
        fee,
        address,
        user_id
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die(
            "Prepare Error: " .
            $conn->error
        );
    }
    /*
     * 12 variables:
     *
     * member_id       = s
     * member_name     = s
     * dob             = s
     * gender          = s
     * age             = i
     * membership_type = s
     * joining_date    = s
     * trainer_name    = s
     * duration        = s
     * fee             = d
     * address         = s
     * user_id         = i
     */
    $stmt->bind_param(
        "ssssissssdsi",
        $member_id,
        $member_name,
        $dob,
        $gender,
        $age,
        $membership_type,
        $joining_date,
        $trainer_name,
        $duration,
        $fee,
        $address,
        $user_id
    );
    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Member Insert Failed: " .
             $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>
