<?php
session_start();
require_once '../../includes/functions.php';

if (!isset($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
require_once '../../includes/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare("DELETE FROM parks WHERE id = ?")->execute([$id]);
    setSuccessMessage('تم الحذف');
}
header('Location: index.php');
