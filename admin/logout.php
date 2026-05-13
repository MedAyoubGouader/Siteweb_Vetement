<?php
require_once __DIR__ . '/../app/config/constants.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

unset($_SESSION['admin_id']);
unset($_SESSION['admin_nom']);
session_destroy();

header('Location: ' . ADMIN_URL . '/login.php');
exit;
