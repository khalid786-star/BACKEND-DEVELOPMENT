<?php
// Simple diploma-level POST form handler with input sanitization.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $message === '') {
        echo 'Please fill in both name and message.';
    } else {
        echo 'Thank you, ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '!';
    }
}
?>
