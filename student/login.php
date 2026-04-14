<?php
session_start();
require_once '../includes/db_connect.php';

if (isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $last_name = $_POST['last_name'];

    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ? AND last_name = ?");
    $stmt->execute([$student_id, $last_name]);
    $student = $stmt->fetch();

    if ($student) {
        $_SESSION['student_db_id'] = $student['id'];
        $_SESSION['student_id'] = $student['student_id'];
        $_SESSION['student_name'] = $student['first_name'] . ' ' . $student['last_name'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Student ID or Last Name.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - SSG Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-green-300 h-screen flex items-center justify-center">
    <div class="bg-green-500 p-8 rounded-2xl shadow-xl w-full max-w-md border border-green-900">
        <div class="text-center mb-8">
            <div class="w-24 h-24 mx-auto mb-4">
    <img src="../assets/ssg-logo.png"
         alt="SSG Logo"
         class="w-full h-full object-contain">
</div>
            <h1 class="text-2xl font-bold text-green-900">Student Portal</h1>
            <p class="text-green-900 text-sm">Log in using your ID and Last Name</p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-6 text-center border border-red-100">
                <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-green-900 mb-2">Student ID</label>
                <div class="relative">
                    <i class="fas fa-id-card absolute left-3 top-3 text-green-900"></i>
                    <input type="text" name="student_id" required placeholder="e.g. 2024-0001" 
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-green-400 rounded-xl focus:ring-2 focus:ring-green-500 focus:bg-white transition-all outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-green-900 mb-2">Last Name</label>
                <div class="relative">
                    <i class="fas fa-user absolute left-3 top-3 text-green-900"></i>
                    <input type="text" name="last_name" required placeholder="Enter your last name" 
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-green-400 rounded-xl focus:ring-2 focus:ring-green-500 focus:bg-white transition-all outline-none">
                </div>
            </div>
            <button type="submit" class="w-full bg-green-800 text-white py-3 rounded-xl font-bold shadow-lg shadow-green-100 hover:bg-green-300 transform hover:-translate-y-0.5 transition-all">
                Access Portal
            </button>
        </form>

        <div class="text-center mt-6 text-xs text-green-900">
        © <?php echo date("Y"); ?> SSG Admin System
    </div>
    
    </div>
</body>
</html>
