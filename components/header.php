<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>MIMI TEDDY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

    <!-- HEADER -->
    <header class="header">

        <div class="logo">
            <a href="/">🐻 MIMI TEDDY</a>
        </div>

        <div class="icons">
            <a href="/login.php">👤</a>
            <a href="/cart.php">🛒</a>
        </div>
    </header>