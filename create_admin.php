<?php
include_once 'includes/db.php';

$username = 'admin';
$password = 'admin123'; // आपका मनपसंद पासवर्ड

// सुरक्षित Bcrypt हैशिंग
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // पहले चेक करें कि कहीं एडमिन पहले से तो नहीं है
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute([':username' => $username]);
    
    if ($stmt->rowCount() == 0) {
        $insert = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
        $insert->execute([
            ':username' => $username,
            ':password' => $hashed_password
        ]);
        echo "<h3 style='color:green;'>Success: Admin details database me securely save ho chuki hain!</h3>";
    } else {
        echo "<h3 style='color:orange;'>Notice: 'admin' username database me pehle se maujood hai.</h3>";
    }
} catch (\PDOException $e) {
    echo "<h3 style='color:red;'>Error: " . $e->getMessage() . "</h3>";
}
?>