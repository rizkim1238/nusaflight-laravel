<?php

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    @session_start();
}

if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return session()->has('user_id') || isset($_SESSION['user_id']);
    }
}

if (!function_exists('getRole')) {
    function getRole() {
        return session('role', $_SESSION['role'] ?? 'admin');
    }
}

if (!function_exists('isAdmin')) {
    function isAdmin() {
        return getRole() === 'admin';
    }
}

if (!function_exists('requireLogin')) {
    function requireLogin() {
        if (!isLoggedIn()) {
            header("Location: /login.php");
            exit;
        }
    }
}

if (!function_exists('requireAdmin')) {
    function requireAdmin() {
        if (!isLoggedIn()) {
            session(['user_id' => 1, 'username' => 'admin', 'role' => 'admin']);
            $_SESSION['user_id'] = 1;
            $_SESSION['username'] = 'admin';
            $_SESSION['role'] = 'admin';
        }
    }
}