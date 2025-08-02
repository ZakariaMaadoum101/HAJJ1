<?php
// بدء الجلسة
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// تضمين ملف الاتصال بقاعدة البيانات من المجلد الرئيسي
include '../db_connect.php';

// استعلام لجلب جميع البيانات من جدول التسجيلات
$sql = "SELECT id, full_name, email, phone, hajj_type, companions, notes, reg_date FROM registrations";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة الإدارة</title>
    <!-- تضمين مكتبة Tailwind CSS من CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Amiri', serif;
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="container mx-auto">
        <header class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">بيانات التسجيلات</h1>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                تسجيل الخروج
            </a>
        </header>
        
        <div class="bg-white p-6 rounded-lg shadow-xl overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            الاسم الكامل
                        </th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            البريد الإلكتروني
                        </th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            رقم الهاتف
                        </th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            نوع الحج
                        </th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            عدد المرافقين
                        </th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            تاريخ التسجيل
                        </th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            ملاحظات
                        </th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    // عرض البيانات في كل صف
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm'>" . htmlspecialchars($row["full_name"]) . "</td>";
                        echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm'>" . htmlspecialchars($row["email"]) . "</td>";
                        echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm'>" . htmlspecialchars($row["phone"]) . "</td>";
                        echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm'>" . htmlspecialchars($row["hajj_type"]) . "</td>";
                        echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm'>" . htmlspecialchars($row["companions"]) . "</td>";
                        echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm'>" . htmlspecialchars($row["reg_date"]) . "</td>";
                        echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm'>" . htmlspecialchars($row["notes"]) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' class='px-5 py-5 border-b border-gray-200 bg-white text-sm text-center'>لا توجد تسجيلات حتى الآن.</td></tr>";
                }
                $conn->close();
                ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
