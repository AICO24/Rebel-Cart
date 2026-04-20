<?php
require_once '../backend/config/database.php';
$token = $_GET['token'] ?? '';
$error = $success = "";

if (empty($token)) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT email FROM users WHERE reset_token = ? AND reset_token_expire > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    $error = "Invalid or expired token. Please request a new link.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $user) {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($password) || strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    }
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    }
    else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expire = NULL WHERE email = ?");
        $update->execute([$hashed, $user['email']]);
        $_SESSION['success'] = "Password successfully reset. You can now login.";
        header("Location: login.php");
        exit();
    }
}
require_once 'includes/header.php';
?>

<div class="max-w-md mx-auto w-full bg-white rounded-xl shadow-sm border border-gray-100 p-8 mt-10 mb-10">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Reset Password</h2>
        <p class="text-sm text-gray-500 mt-2">Enter your new secure password</p>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-6 text-sm text-center border border-red-100 font-medium">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php
endif; ?>

    <?php if ($user): ?>
        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                <input type="password" name="password" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 border p-2.5 transition outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                <input type="password" name="confirm_password" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 border p-2.5 transition outline-none">
            </div>
            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 transition">
                Reset Password
            </button>
        </form>
    <?php
else: ?>
        <div class="mt-6 text-center text-sm text-gray-500">
            <a href="forgot-password.php" class="text-brand-600 font-bold hover:text-brand-700">Request a new link</a>
        </div>
    <?php
endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
