<?php
include("db.php");

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    if (empty($username) || empty($password) || empty($role)) {
        $error = "All fields are required!";
    } else {

        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username already exists!";
        } else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare(
                "INSERT INTO users (username, password, role, created_at) 
                 VALUES (?, ?, ?, NOW())"
            );
            $stmt->bind_param("sss", $username, $hashed, $role);

            if ($stmt->execute()) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>

<?php
if (isset($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Role:
    <select name="role" required>
        <option value="">-- Select Role --</option>
        <option value="admin">Admin</option>
        <option value="encoder">Encoder</option>
    </select><br><br>

    <button type="submit" name="register">Register</button>
    <a href="/DENNIS/index.php">Already have an account? Click here</a>
</form>

</body>
</html>
