
<?php

require 'protect.php';
require '../config/db_connection.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid Request!');
}

// Validate ID
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die('Invalid News ID!');
}

$id = (int) $_POST['id'];

// Find news record
$stmt = $pdo->prepare("SELECT image FROM news WHERE id = ?");
$stmt->execute([$id]);

$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    die('News not found!');
}

// Delete news record
$stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
$stmt->execute([$id]);

// Delete associated image
$uploadDir = "../uploads/news/";

if (!empty($news['image'])) {
    $imagePath = $uploadDir . basename($news['image']);

    if (is_file($imagePath)) {
        unlink($imagePath);
    }
}

// Redirect back to news page
header("Location: news.php?deleted=1");
exit;

?>
