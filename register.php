<?php
include "db.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    /* Password validation */
    if (strlen($password) < 8) {
        die("Password must contain at least 8 characters.
        <br><br><a href='register.html'>Go Back</a>");
    }
    if (!preg_match('/[A-Z]/', $password)) {
        die("Password must contain at least 1 uppercase letter.
        <br><br><a href='register.html'>Go Back</a>");
    }
    if (!preg_match('/[a-z]/', $password)) {
        die("Password must contain at least 1 lowercase letter.
        <br><br><a href='register.html'>Go Back</a>");
    }
    if (!preg_match('/[0-9]/', $password)) {
        die("Password must contain at least 1 number.
        <br><br><a href='register.html'>Go Back</a>");
    }
    if (!preg_match('/[@#$%^&+=!]/', $password)) {
        die("Password must contain at least 1 special character.
        <br><br><a href='register.html'>Go Back</a>");
    }
    /* Check duplicate email */
    $check = $conn->prepare(
        "SELECT user_id FROM users WHERE email = ?"
    );
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $check->close();
        $conn->close();
        die("Email Already Registered.
        <br><br><a href='register.html'>Go Back</a>");
    }
    $check->close();
    /* Hash password */
    $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );
    /* Insert user */
    $sql = "INSERT INTO users
            (username, password, email, mobile)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare Error: " . $conn->error);
    }
    $stmt->bind_param(
        "ssss",
        $username,
        $hashed_password,
        $email,
        $mobile
    );
    if ($stmt->execute()) {
        /*
         * Get the newly created user ID
         */
        $user_id = $conn->insert_id;
        /*
         * Store user ID in session
         */
        session_start();
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        header("Location: member.html");
        exit();
    } else {
        echo "Registration Failed: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
