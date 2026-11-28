<?php
session_start();
include "db.php";
/* Check whether user is logged in */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];
/* Check whether Member ID is provided */
if (!isset($_GET['id'])) {
    die("Member ID not provided.");
}
$member_id = $_GET['id'];
/*
 * Delete ONLY if the member belongs
 * to the logged-in user.
 */
$stmt = $conn->prepare(
    "DELETE FROM members
     WHERE member_id = ?
     AND user_id = ?"
);
if (!$stmt) {
    die(
        "Prepare Error: " .
        $conn->error
    );
}
$stmt->bind_param(
    "si",
    $member_id,
    $user_id
);
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        header("Location: dashboard.php");
      exit();
    } else {
        die(
            "<h2>Access Denied</h2>
            <p>You cannot delete another user's member record.</p>
            <br>
            <a href='dashboard.php'>Go to Dashboard</a>"
        );
    }
} else {
    echo "Delete Failed: " .
         $stmt->error;
}
$stmt->close();
$conn->close();
?>
