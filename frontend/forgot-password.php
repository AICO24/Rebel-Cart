<?php
require_once '../backend/config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Valid email is required.";
    }
    else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $token = bin2hex(random_bytes(32));
            $expire = date("Y-m-d H:i:s", strtotime('+1 hour'));

            $update = $pdo->prepare("UPDATE users SET reset_token = ?, reset_token_expire = ? WHERE email = ?");
            $update->execute([$token, $expire, $email]);

            $reset_link = "http://" . $_SERVER['HTTP_HOST'] . str_replace("forgot-password.php", "reset-password.php", $_SERVER['PHP_SELF']) . "?token=" . $token;

            // Alternative method: Just reveal the link directly to the user
            $success = "For testing/local: Click the link below to reset your password!";
            $dev_link = $reset_link;
        }
        else {
            // Give same format message for security so emails can't be guessed, but don't give a link.
            $success = "If your email is registered, the system can generate a reset link.";
        }
    }
}
require_once 'includes/header.php';
?>

<div class="max-w-md mx-auto w-full bg-white rounded-xl shadow-sm border border-gray-100 p-8 mt-10 mb-10">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Forgot Password</h2>
        <p class="text-sm text-gray-500 mt-2">Enter your email to generate a reset link</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-6 text-sm text-center border border-red-100 font-medium">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php
endif; ?>

    <?php if (isset($success)): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 text-sm text-center border border-green-100 font-medium break-words">
            <?php echo htmlspecialchars($success); ?>
            <?php if (isset($dev_link)): ?>
                <div class="mt-4 p-3 bg-white border border-green-200 rounded text-center">
                    <p class="text-xs text-gray-500 mb-2">Siguraduhing sa'yo lang ang link na ito:</p>
                    <a href="<?php echo htmlspecialchars($dev_link); ?>" class="text-brand-600 font-bold underline break-all"><?php echo htmlspecialchars($dev_link); ?></a>
                </div>
            <?php
    endif; ?>
        </div>
    <?php
endif; ?>

    <form method="POST" class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" name="email" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 border p-2.5 transition outline-none">
        </div>
        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 transition">
            Generate Reset Link
        </button>
    </form>
    <div class="mt-6 text-center text-sm text-gray-500">
        Remembered it? <a href="login.php" class="text-brand-600 font-bold hover:text-brand-700">Back to login</a>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
