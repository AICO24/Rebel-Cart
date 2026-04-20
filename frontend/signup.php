<?php
require_once '../backend/config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: products.php");
    exit();
}

$errors = [];
$name = $email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name)) {
        $errors['name'] = "Name is required";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required";
    }
    elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters";
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match";
    }

    // Check if email exists
    if (empty($errors['email'])) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = "Email is already registered";
        }
    }

    if (empty($errors)) {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashed_password])) {
                $_SESSION['success'] = "Registration successful! Please log in.";
                header("Location: login.php");
                exit();
            }
            else {
                $errors['general'] = "Something went wrong. Please try again later.";
            }
        }
        catch (PDOException $e) {
            $errors['general'] = "A database error occurred. Please try again later.";
        }
    }
}

require_once 'includes/header.php';
?>

<div class="max-w-md mx-auto w-full bg-white rounded-xl shadow-sm border border-gray-100 p-8 mt-10">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Create Account</h2>
        <p class="text-sm text-gray-500 mt-2">Join Rebel Cart to start shopping effortlessly</p>
    </div>

    <?php if (isset($errors['general'])): ?>
        <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-6 text-sm text-center border border-red-100">
            <?php echo htmlspecialchars($errors['general']); ?>
        </div>
    <?php
endif; ?>

    <form method="POST" action="signup.php" class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50 border p-2.5 transition <?php echo isset($errors['name']) ? 'border-red-500 ring-1 ring-red-500' : ''; ?>">
            <?php if (isset($errors['name'])): ?>
                <p class="text-red-500 text-xs mt-1.5"><?php echo $errors['name']; ?></p>
            <?php
endif; ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50 border p-2.5 transition <?php echo isset($errors['email']) ? 'border-red-500 ring-1 ring-red-500' : ''; ?>">
            <?php if (isset($errors['email'])): ?>
                <p class="text-red-500 text-xs mt-1.5"><?php echo $errors['email']; ?></p>
            <?php
endif; ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50 border p-2.5 transition <?php echo isset($errors['password']) ? 'border-red-500 ring-1 ring-red-500' : ''; ?>">
            <?php if (isset($errors['password'])): ?>
                <p class="text-red-500 text-xs mt-1.5"><?php echo $errors['password']; ?></p>
            <?php
endif; ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
            <input type="password" name="confirm_password" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50 border p-2.5 transition <?php echo isset($errors['confirm_password']) ? 'border-red-500 ring-1 ring-red-500' : ''; ?>">
            <?php if (isset($errors['confirm_password'])): ?>
                <p class="text-red-500 text-xs mt-1.5"><?php echo $errors['confirm_password']; ?></p>
            <?php
endif; ?>
        </div>

        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-colors duration-200">
            Sign Up
        </button>
    </form>

    <div class="mt-8 text-center text-sm text-gray-500">
        Already have an account? <a href="login.php" class="text-brand-600 font-semibold hover:text-brand-500 transition">Log in</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
