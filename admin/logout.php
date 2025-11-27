<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Destroy session and redirect to login
session_destroy();
setFlashMessage('success', 'You have been logged out successfully.');
redirect('login.php');
?>

