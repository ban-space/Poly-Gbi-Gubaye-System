<?php
require_once __DIR__ . '/../utils/auth.php';

if (empty($_SESSION['user_id'])) {
    header('Location: ../pages/login.php');
    exit;
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('This page is only for administrators.');
}
