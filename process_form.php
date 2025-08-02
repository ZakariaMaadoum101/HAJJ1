<?php
// تضمين ملف الاتصال بقاعدة البيانات. هذا الملف الآن يقوم بإنشاء الجدول إذا لم يكن موجوداً.
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // جمع البيانات من النموذج
    $full_name = $_POST['full-name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $hajj_type = $_POST['hajj-type'];
    $companions = $_POST['companions'];
    $notes = $_POST['notes'];

    // استخدام Prepared Statements لمنع SQL Injection
    $sql_insert = "INSERT INTO registrations (full_name, email, phone, hajj_type, companions, notes) 
                   VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("ssssis", $full_name, $email, $phone, $hajj_type, $companions, $notes);

    // تنفيذ الاستعلام
    if ($stmt->execute()) {
        // إعادة توجيه المستخدم إلى صفحة الشكر
        header("Location: success.php");
        exit();
    } else {
        echo "حدث خطأ: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
