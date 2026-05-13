<?php
require_once __DIR__ . '/../app/config/constants.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

unset($_SESSION['client_id']);
unset($_SESSION['client_nom']);
unset($_SESSION['client_prenom']);
// Keep flash messages if defined before destroy, or just redirect
session_destroy();

header('Location: ' . BASE_URL . '/index.php');
exit;
