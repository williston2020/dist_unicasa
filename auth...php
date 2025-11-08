<?php
require_once 'config.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Function to check if user has specific role
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

// Function to check if user is admin
function isAdmin() {
    return hasRole('administrador');
}

// Function to check if user is operator
function isOperator() {
    return hasRole('operador');
}

// Function to require login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit();
    }
}

// Function to require admin role
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: dashboard.php?error=access_denied');
        exit();
    }
}

// Function to logout user
function logout() {
    session_destroy();
    header('Location: index.php');
    exit();
}

// Handle logout request
if (isset($_GET["action"]) && $_GET["action"] == "logout") {
    logout();
}
?>

