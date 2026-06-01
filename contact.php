<?php
header('Content-Type: application/json');
include_once 'includes/db.php';
include_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name) || !$email || empty($subject) || empty($message)) {
        echo json_with_status('error', 'Validation Failure: Ensure all variables match input structural patterns.');
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (:name, :email, :subject, :message)");
        $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':subject' => $subject,
            ':message' => $message
        ]);

        /* Email Transmission Stub (Production Extension point)
           @mail($email, "Portfolio: " . $subject, $message, "From: webmaster@example.com");
        */

        echo json_with_status('success', 'Your transmission was received and processed successfully.');
        exit;
    } catch (\PDOException $e) {
        echo json_with_status('error', 'Operational Fault: Secure entry processing failure.');
        exit;
    }
} else {
    echo json_with_status('error', 'Invalid Request Method.');
}

function json_with_status($status, $msg) {
    return json_encode(['status' => $status, 'message' => $msg]);
}
?>