<?php
/**
 * تسجيل الخروج
 */

session_start();

// destroy session
$_SESSION = array();
session_destroy();

// redirect to login page
header('Location: ../login.php');
exit;
