<?php
// app/lib/auth_client.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function isClientLoggedIn() {
    return isset($_SESSION['client_id']);
}

function requireClientLogin() {
    if (!isClientLoggedIn()) {
        header('Location: /site-de-vetement/public/login.php');
        exit;
    }
}
