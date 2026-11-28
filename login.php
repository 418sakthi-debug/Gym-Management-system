```php
<?php
session_start();
include "db.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($email === "" || $password === "") {
        die("Please enter both email and password. <a href='login.html'>Try again</a>");
    }
    $stmt = $conn->prepare(
        "SELECT user_id, username, password FROM users WHERE email = ?"
    );
    if (!$stmt) {
        die("Database query error: " . $conn->error);
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($user = $result->fetch_assoc()) {
        // Supports both newly hashed passwords and older plain-text passwords.
        $storedPassword = $user["password"];
        $validPassword = password_verify($password, $storedPassword);
        if (!$validPassword && $password === $storedPassword) {
            $validPassword = true;
            // Upgrade an older plain-text password to a secure hash.
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upgrade = $conn->prepare(
                "UPDATE users SET password = ? WHERE user_id = ?"
            );
            $upgrade->bind_param("si", $newHash, $user["user_id"]);
            $upgrade->execute();
            $upgrade->close();
        }
        if ($validPassword) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            header("Location: dashboard.php");
            exit();
        }
    }
    $stmt->close();
    $conn->close();
    echo "<h2>Invalid email or password</h2>";
    echo "<p>Please check your details and try again.</p>";
    echo "<a href='login.html'>Back to Login</a>";
} else {
    header("Location: login.html");
    exit();
}
?>
```
