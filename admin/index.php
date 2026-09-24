<?php
require'protect.php';
require '../config/db_connection.php';

$applications = $pdo->query('SELECT COUNT(*) FROM applications')->fetchColumn();

$news = $pdo->query('SELECT COUNT(*) FROM news')->fetchColumn();

$gallery = $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn();

 ?>
 <!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/admin.css">
    <title>Dashboard</title>
 </head>
 <body>
    <?php include 'partials/admin-header.php'  ?>
    <?php include 'partials/admin-sidebar.php'  ?>
    <main class="dashboard container">
    <h1>Dashboard</h1>
    <div class="cards">
        <div class="card">
            <h2><?php echo $applications; ?></h2>
            <p>Applications</p>
        </div>
        <div class="card">
            <h2><?php echo $news; ?></h2>
            <p>News Post</p>
        </div>
        <div class="card">
            <h2><?php echo $gallery; ?></h2>
            <p>Gallery Items</p>
        </div>
    </div>
    </main>
 </body>
 </html> 

//
