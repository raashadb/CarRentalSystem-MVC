<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iKarRental</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
    <div class="container">
        <h1>iKarRental</h1>
        <nav>
            <a href="index.php?page=home">Home</a>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="index.php?page=profile">Profile</a>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a href="index.php?page=admin">Admin Panel</a>
                <?php endif; ?>
                <a href="index.php?page=logout">Logout</a>
            <?php else: ?>
                <a href="index.php?page=login">Login</a>
                <a href="index.php?page=register">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
