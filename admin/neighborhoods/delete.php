<?php
/**
 * حذف حي
 */

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit;
}

if ($_SESSION['user_role'] !== 'admin') {
    setErrorMessage('ليس لديك صلاحية لهذه العملية');
    header('Location: index.php');
    exit;
}

require_once '../../includes/db.php';
require_once '../../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM neighborhoods WHERE id = ?");
        $stmt->execute([$id]);
        setSuccessMessage('تم حذف الحي بنجاح');
    } catch (PDOException $e) {
        setErrorMessage('حدث خطأ أثناء حذف الحي');
    }
}

header('Location: index.php');
exit;
