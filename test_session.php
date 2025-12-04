<?php
include 'config.php';

echo "<h2>Test Session & Login</h2>";
echo "<hr>";

// Test 1: Session
echo "<h3>1. Test Session</h3>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Status: " . (session_status() == PHP_SESSION_ACTIVE ? "Active" : "Inactive") . "</p>";

// Test 2: Set Session
$_SESSION['test'] = 'berhasil';
echo "<p>Set session test: " . $_SESSION['test'] . "</p>";

// Test 3: Login Manual
echo "<h3>2. Test Login Manual</h3>";
echo "<p>Username: admin</p>";
echo "<p>Password: admin123</p>";

$username = 'admin';
$password = 'admin123';

$stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<p style='color: green;'>✅ Admin ditemukan di database</p>";
    echo "<p>Username: " . $admin['username'] . "</p>";
    echo "<p>Password di DB: " . $admin['password'] . "</p>";
    
    // Direct comparison
    if ($password === $admin['password']) {
        echo "<p style='color: green;'>✅ Password cocok!</p>";
        $_SESSION['admin'] = $username;
        echo "<p>Session admin sudah diset: " . $_SESSION['admin'] . "</p>";
        echo "<p><a href='index.php' style='padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>Login Berhasil - Ke Dashboard</a></p>";
    } else {
        echo "<p style='color: red;'>❌ Password tidak cocok</p>";
        echo "<p>Password input: '$password'</p>";
        echo "<p>Password DB: '" . $admin['password'] . "'</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Admin tidak ditemukan</p>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Session & Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 8px; margin-top: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <!-- Output PHP di atas -->
    </div>
</body>
</html>
