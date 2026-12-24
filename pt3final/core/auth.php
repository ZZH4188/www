<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin()
{
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');

    if (empty($_SESSION['staff'])) {
        header('Location: ' . BASE_URL . 'logincontroller/index');
        exit;
    }
}

function isAdmin()
{
    return isset($_SESSION['staff']['role'])
        && $_SESSION['staff']['role'] === 'Admin';
}

function requireAdmin()
{
    requireLogin();

    if (!isAdmin()) {
        http_response_code(403);

        exit(
            'Access denied. You do not have permission to perform this operation.'
        );
    }
}