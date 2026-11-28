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
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST['member_id'];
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
    /*
     * UPDATE only if the member belongs
     * to the logged-in user.
     */
    $sql = "UPDATE members SET
            member_name = ?,
            dob = ?,
            gender = ?,
            age = ?,
            membership_type = ?,
            joining_date = ?,
            trainer_name = ?,
            duration = ?,
            fee = ?,
            address = ?
            WHERE member_id = ?
            AND user_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die(
            "Prepare Error: " .
            $conn->error
        );
    }
    $stmt->bind_param(
        "sssissssdssi",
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
        $member_id,
        $user_id
    );
    if ($stmt->execute()) {
        if ($stmt->affected_rows >= 0) {
            header("Location: dashboard.php");
            exit();
        }
    } else {
        echo "Update Failed: " .
             $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>
