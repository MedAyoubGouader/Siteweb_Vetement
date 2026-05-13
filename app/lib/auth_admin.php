<?php
// app/lib/auth_admin.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: /site-de-vetement/admin/login.php');
        exit;
    }
}
