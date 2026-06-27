<?php
/**
 * ملف الاتصال بقاعدة البيانات
 * نظام التصنيف الذكي لأحياء منطقة حائل
 */

// إعدادات الاتصال بقاعدة البيانات
define('DB_HOST', 'localhost');
define('DB_NAME', 'hail_quality_index');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// محاولة الاتصال بقاعدة البيانات
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    // ضبط الترميز
    $pdo->exec("SET NAMES utf8mb4");
    $pdo->exec("SET CHARACTER SET utf8mb4");

} catch (PDOException $e) {
    // في حالة فشل الاتصال، نعرض رسالة خطأ
    error_reporting(0);
    ini_set('display_errors', 0);

    // رسالة الخطأ العامة
    $error_message = "عذراً، حدث خطأ في الاتصال بقاعدة البيانات. يرجى المحاولة لاحقاً.";

    // إذا كان وضع التطوير، نعرض رسالة مفصلة
    if (getenv('APP_ENV') === 'development' || $_SERVER['REMOTE_ADDR'] === '127.0.0.1' || $_SERVER['REMOTE_ADDR'] === '::1') {
        $error_message .= "<br>Error: " . $e->getMessage();
    }

    die($error_message);
}

/**
 * دالة للتحقق من تسجيل الدخول
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * دالة للحصول على معرف المستخدم الحالي
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * دالة للحصول على دور المستخدم الحالي
 */
function getCurrentUserRole() {
    return $_SESSION['user_role'] ?? null;
}

/**
 * دالة للتحقق من صلاحية المشرف
 */
function isAdmin() {
    return getCurrentUserRole() === 'admin';
}

/**
 * دالة للتحقق من صلاحية المحرر
 */
function isEditor() {
    $role = getCurrentUserRole();
    return $role === 'admin' || $role === 'editor';
}
