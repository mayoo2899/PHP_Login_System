<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.25);
            max-width: 420px;
            width: 100%;
            padding: 32px 28px;
            text-align: center;
        }
        .dashboard-card h1 { font-size: 1.6rem; color: #0f172a; margin-bottom: 8px; }
        .dashboard-card p  { color: #64748b; margin-bottom: 24px; }
        .logout-btn {
            display: inline-block;
            padding: 11px 32px;
            border-radius: 999px;
            background: linear-gradient(135deg, #4c6fff, #9b51e0);
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            transition: filter 0.15s ease;
        }
        .logout-btn:hover { filter: brightness(1.08); }
    </style>
</head>
<body>
    <div class="dashboard-card">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
        <p>You are logged in as <strong><?= htmlspecialchars($_SESSION['user_email']) ?></strong></p>
        <a href="logout.php" class="logout-btn">Log Out</a>
    </div>
</body>
</html>
