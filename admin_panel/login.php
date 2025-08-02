<?php
session_start();

$username = "zakaria";
$password = "hajj123";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        if ($_POST['username'] === $username && $_POST['password'] === $password) {
            $_SESSION['loggedin'] = true;
            header("Location: admin.php");
            exit;
        } else {
            $error_message = "اسم المستخدم أو كلمة المرور غير صحيحة.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - لوحة الإدارة</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- خط Amiri -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Amiri', serif;
            background-color: #f7f7f7;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-10 rounded-lg shadow-xl text-center max-w-md w-full">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">تسجيل الدخول</h1>
        <?php if ($error_message): ?>
            <p class="bg-red-100 border-r-4 border-red-500 text-red-700 p-4 mb-4 text-right" role="alert">
                <?php echo $error_message; ?>
            </p>
        <?php endif; ?>
        <form action="login.php" method="POST" class="space-y-6 text-right">
            <div>
                <label for="username" class="block text-gray-700 font-semibold mb-2">اسم المستخدم:</label>
                <input type="text" id="username" name="username" required
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 transition duration-300">
            </div>
            <div>
                <label for="password" class="block text-gray-700 font-semibold mb-2">كلمة المرور:</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 transition duration-300">
            </div>
            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-lg transition duration-300 shadow-md">
                تسجيل الدخول
            </button>
        </form>
    </div>
</body>
</html>
