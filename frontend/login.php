<?php
require_once '../backend/config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: products.php");
    exit();
}

$errors = [];
$email = "";
$success_msg = "";

if (isset($_SESSION['success'])) {
    $success_msg = $_SESSION['success'];
    unset($_SESSION['success']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email)) {
        $errors['email'] = "Email is required";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true); // Prevent session fixation attacks
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header("Location: products.php");
                exit();
            }
            else {
                // General error for security (don't specify which is wrong)
                $errors['general'] = "Invalid email or password.";
            }
        }
        catch (PDOException $e) {
            $errors['general'] = "Database error occurred.";
        }
    }
}

require_once 'includes/header.php';
?>

<div class="max-w-md mx-auto w-full bg-white rounded-xl shadow-sm border border-gray-100 p-8 mt-10">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Welcome Back</h2>
        <p class="text-sm text-gray-500 mt-2">Log in to continue shopping</p>
    </div>

    <?php if ($success_msg): ?>
        <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-6 text-sm text-center font-medium border border-green-100 shadow-sm">
            <?php echo htmlspecialchars($success_msg); ?>
        </div>
    <?php
endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-6 text-sm text-center font-medium border border-red-100 shadow-sm">
            <?php echo htmlspecialchars($_SESSION['error']); ?>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php
endif; ?>

    <?php if (isset($errors['general'])): ?>
        <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-6 text-sm text-center font-medium border border-red-100 shadow-sm">
            <?php echo htmlspecialchars($errors['general']); ?>
        </div>
    <?php
endif; ?>

    <form method="POST" action="login.php" class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50 border p-2.5 transition <?php echo isset($errors['email']) || isset($errors['general']) ? 'border-red-500 ring-1 ring-red-500' : ''; ?>">
            <?php if (isset($errors['email'])): ?>
                <p class="text-red-500 text-xs mt-1.5"><?php echo $errors['email']; ?></p>
            <?php
endif; ?>
        </div>

        <div>
            <div class="flex justify-between items-center mb-1">
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <a href="forgot-password.php" class="text-xs text-brand-600 font-semibold hover:text-brand-500 transition">Forgot password?</a>
            </div>
            <input type="password" name="password" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50 border p-2.5 transition <?php echo isset($errors['password']) || isset($errors['general']) ? 'border-red-500 ring-1 ring-red-500' : ''; ?>">
            <?php if (isset($errors['password'])): ?>
                <p class="text-red-500 text-xs mt-1.5"><?php echo $errors['password']; ?></p>
            <?php
endif; ?>
        </div>

        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-colors duration-200">
            Log In
        </button>
    </form>

    <div class="mt-8 text-center text-sm text-gray-500">
        Don't have an account? <a href="signup.php" class="text-brand-600 font-semibold hover:text-brand-500 transition">Sign up</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
