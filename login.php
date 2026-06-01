<?php
include_once 'includes/db.php';
include_once 'includes/auth.php';

$error = '';

if (is_admin()) {
    header("Location: admin/dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Setup Secure Session Footprints
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['username'] = $user['username'];
            header("Location: admin/dashboard.php");
            exit;
        } else {
            $error = 'Invalid administrative security credentials.';
        }
    } else {
        $error = 'All login input fields are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Portal Gateway</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 flex items-center justify-center min-h-screen px-4">
    <div class="w-full max-w-md bg-slate-800 rounded-2xl p-8 shadow-2xl border border-slate-700">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-white">Secure Workspace Login</h1>
            <p class="text-slate-400 text-sm mt-1">Provide administrative tokens</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-rose-500/20 text-rose-300 border border-rose-500/40 p-3 rounded-xl text-sm mb-4 text-center">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Username</label>
                <input type="text" name="username" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl px-4 py-2.5 focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-slate-900 border border-slate-700 text-white rounded-xl px-4 py-2.5 focus:outline-none focus:border-blue-500">
            </div>
            <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transition duration-200">Authenticate Signature</button>
        </form>
        <div class="text-center mt-6">
            <a href="index.php" class="text-sm text-slate-400 hover:text-white"><i class="fas fa-arrow-left"></i> Return Home</a>
        </div>
    </div>
</body>

</html>