<?php
// reset-admin.php
require_once 'config/database.php';

$email = 'rufysanctuary@gmail.com';
$newPassword = 'admin123';

// Hash the new password
$hashed = password_hash($newPassword, PASSWORD_DEFAULT);

// Check if admin exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    // Update password
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    $stmt->execute([$hashed, $email]);
    echo "✅ Password updated for $email. New password: <strong>$newPassword</strong>";
} else {
    // Create admin user
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'admin', 'active')");
    $stmt->execute(['System Administrator', $email, $hashed]);
    echo "✅ Admin user created. Email: $email, Password: <strong>$newPassword</strong>";
}
?>