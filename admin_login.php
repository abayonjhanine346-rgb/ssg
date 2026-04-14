<?php
session_start();
require_once 'includes/db_connect.php';

if (isset($_SESSION['admin_logged_in'])) {
    header("Location: index.php");
    exit();
}

$error = "";

/* Officers List */
$officers = [
    "Juan Dela Cruz" => "President",
    "Maria Santos"   => "Vice President",
    "Carlo Reyes"    => "Secretary",
    "Ana Lopez"      => "Treasurer",
    "Mark Lim"       => "Auditor"
];

/* Same Password */
$common_password = "ssg2024";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $position  = $_POST["position"];
    $password  = $_POST["password"];

    if (
        isset($officers[$full_name]) &&
        $officers[$full_name] === $position &&
        $password === $common_password
    ) {

        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_name"] = $full_name;
        $_SESSION["admin_position"] = $position;

        header("Location: index.php");
        exit();

    } else {
        $error = "Invalid full name, position, or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SSG Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body class="bg-green-300 h-screen flex items-center justify-center">

<div class="bg-green-500 p-8 rounded-2xl shadow-xl w-full max-w-md border border-green-900">

    <div class="text-center mb-8">
        <div class="w-24 h-24 mx-auto mb-4">
            <img src="assets/ssg-logo.png"
                 alt="SSG Logo"
                 class="w-full h-full object-contain">
        </div>
        <h2 class="text-2xl font-bold text-green-900">SSG Admin Login</h2>
        <p class="text-green-900 text-sm">Student Government System</p>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-6 text-sm text-center border border-red-100">
            <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">

        <!-- Full Name -->
        <div>
            <label class="block text-sm font-semibold text-green-900 mb-2">Full Name</label>
            <div class="relative">
                <i class="fas fa-user absolute left-3 top-3 text-green-900"></i>
                <input type="text" name="full_name" required
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-green-400 rounded-xl focus:ring-2 focus:ring-green-500 focus:bg-white outline-none"
                    placeholder="Enter full name">
            </div>
        </div>

        <!-- Position -->
        <div>
            <label class="block text-sm font-semibold text-green-900 mb-2">Position</label>
            <div class="relative">
                <i class="fas fa-briefcase absolute left-3 top-3 text-green-900"></i>
                <select name="position" required
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-green-400 rounded-xl focus:ring-2 focus:ring-green-500 focus:bg-white outline-none">
                    <option value="">Select Position</option>
                    <option>President</option>
                    <option>Vice President</option>
                    <option>Secretary</option>
                    <option>Treasurer</option>
                    <option>Auditor</option>
                </select>
            </div>
        </div>

        <!-- Password -->
        <div>
            <label class="block text-sm font-semibold text-green-900 mb-2">Password</label>
            <div class="relative">
                <i class="fas fa-lock absolute left-3 top-3 text-green-900"></i>
                <input type="password" name="password" required
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-green-400 rounded-xl focus:ring-2 focus:ring-green-500 focus:bg-white outline-none"
                    placeholder="Enter password">
            </div>
        </div>

        <!-- Button -->
        <button type="submit"
            class="w-full bg-green-800 text-white py-3 rounded-xl font-bold shadow-lg shadow-green-100 hover:bg-green-300 hover:text-green-900 transform hover:-translate-y-0.5 transition-all">
            Login
        </button>

    </form>

    <div class="text-center mt-6 text-xs text-green-900">
        © <?php echo date("Y"); ?> SSG Admin System
    </div>

</div>

</body>
</html>