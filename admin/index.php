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
    <?php include __DIR__ .'/partials/head.php';?>
    <main class="dashboard container">
    <h1><i class="fa-solid fa-gauge-high"></i> Dashboard</h1>
    <div class="cards">
        <div class="card T_app">
            <h2><i class="fa-solid fa-file-signature"></i> <?php echo $applications; ?></h2>
            <p> Total Applications</p>
        </div>
        <div class="card T_post">
            <h2><i class="fa-solid fa-newspaper"></i> <?php echo $news; ?></h2>
            <p> Total News Posts</p>
        </div>
        <div class="card G_item">
            <h2><i class="fa-solid fa-images"></i> <?php echo $gallery; ?></h2>
            <p> Gallery Items</p>
        </div>
    </div>
    </main>
 </body>
 </html> 

//
