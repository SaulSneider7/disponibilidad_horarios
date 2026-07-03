<?php

function checkAuth() {
    if (!isset($_SESSION['role'])) {
        $is_admin_path = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
        header("Location: " . ($is_admin_path ? '../index.php' : 'index.php'));
        exit;
    }
}

function checkProfesorAuth() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'profesor' || !isset($_SESSION['profesor'])) {
        $is_admin_path = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
        header("Location: " . ($is_admin_path ? '../index.php' : 'index.php'));
        exit;
    }
}

function checkAdminAuth() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin' || !isset($_SESSION['admin'])) {
        $is_admin_path = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
        header("Location: " . ($is_admin_path ? '../index.php' : 'index.php'));
        exit;
    }
}
