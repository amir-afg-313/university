
<?php

require 'protect.php';
require '../config/db_connection.php';

// 1. Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid Request!');
}

$id = (int) $_GET['id'];

// 2. Fetch existing news
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);

$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    die('News not found');
}

// 3. Variables
$error = '';
$success = '';

$uploadDir = "../uploads/news/";

// 4. Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title_en = $_POST['title_en'];
    $title_ps = $_POST['title_ps'];
    $title_fa = $_POST['title_fa'];

    $body_en = $_POST['body_en'];
    $body_ps = $_POST['body_ps'];
    $body_fa = $_POST['body_fa'];

    $date = $_POST['date'];

    // Keep old image
    $imageName = $news['image'];

    // 5. Handle new image (optional)
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Image upload failed!';
        } else {

            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $fileType = mime_content_type($_FILES['image']['tmp_name']);

            if (!in_array($fileType, $allowedTypes, true)) {
                $error = 'Only JPG, PNG and WEBP images are allowed!';
            } else {

                $newImageName = time() . '_' .
                    bin2hex(random_bytes(4)) . '.' .
                    pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

                $targetFile = $uploadDir . $newImageName;

                if (move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    $targetFile
                )) {

                    // Delete old image after successful upload
                    if (
                        !empty($news['image']) &&
                        file_exists($uploadDir . $news['image'])
                    ) {
                        unlink($uploadDir . $news['image']);
                    }

                    $imageName = $newImageName;

                } else {
                    $error = 'Could not save uploaded image!';
                }
            }
        }
    }

    // 6. Update database
    if (!$error) {

        $stmt = $pdo->prepare("
            UPDATE news SET
                title_en = ?,
                title_ps = ?,
                title_fa = ?,
                content_en = ?,
                content_ps = ?,
                content_fa = ?,
                created_at = ?,
                image = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $title_en,
            $title_ps,
            $title_fa,
            $body_en,
            $body_ps,
            $body_fa,
            $date,
            $imageName,
            $id
        ]);

        // Refresh news data
        $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
        $stmt->execute([$id]);
        $news = $stmt->fetch(PDO::FETCH_ASSOC);

        $success = 'News updated successfully!';


    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>"
      dir="<?php echo htmlspecialchars($dir); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/admin.css">
    <script defer src="assets/javascript/admin.js"></script>

    <title>Edit News</title>
</head>

<body>

<?php include 'partials/admin-header.php'; ?>
<?php include 'partials/admin-sidebar.php'; ?>
<?php include __DIR__ . '/partials/head.php'; ?>

<main class="admin-container container news-form">

    <h1>Update News</h1>

    <?php if ($error): ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
    <div class="success-alert">
        <div class="success-icon">
            <i class="success-check">✓</i>
        </div>

        <div class="success-content">
            <strong>Success!</strong>
            <p><?php echo htmlspecialchars($success); ?></p>
        </div>

        <button type="button" class="alert-close"
                onclick="this.parentElement.remove()">
            &times;
        </button>
    </div>
<?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <h3>English</h3>

        <label for="title_en">Title (EN)</label>
        <input type="text" id="title_en" name="title_en"
               value="<?php echo htmlspecialchars($news['title_en']); ?>"
               required>

        <label for="body_en">Body (EN)</label>
        <textarea name="body_en" id="body_en" required><?php
            echo htmlspecialchars($news['content_en']);
        ?></textarea>


        <h3>Pashto</h3>

        <label for="title_ps">Title (پښتو)</label>
        <input type="text" id="title_ps" name="title_ps"
               value="<?php echo htmlspecialchars($news['title_ps']); ?>"
               dir="rtl" required>

        <label for="body_ps">Body (پښتو)</label>
        <textarea name="body_ps" id="body_ps"
                  dir="rtl" required><?php
            echo htmlspecialchars($news['content_ps']);
        ?></textarea>


        <h3>Dari</h3>

        <label for="title_fa">Title (دری)</label>
        <input type="text" id="title_fa" name="title_fa"
               value="<?php echo htmlspecialchars($news['title_fa']); ?>"
               dir="rtl" required>

        <label for="body_fa">Body (دری)</label>
        <textarea name="body_fa" id="body_fa"
                  dir="rtl" required><?php
            echo htmlspecialchars($news['content_fa']);
        ?></textarea>


        <div class="form-group date-group">

    <label for="date">
        <span class="date-label-icon">▦</span>
        Publication Date
    </label>

    <div class="date-input-wrapper">

        <input
            type="date"
            id="date"
            name="date"
            value="<?php echo htmlspecialchars(
                date('Y-m-d', strtotime($news['created_at']))
            ); ?>"
            required
        >

    </div>

    <small>Select the date when this news was published.</small>

</div>


       
<div class="news-image-section">

    <label class="section-label">News Image</label>

    <div class="image-preview-card">

        <div class="image-preview">
            <?php if (!empty($news['image'])): ?>
                <img
                    src="../uploads/news/<?php echo htmlspecialchars($news['image']); ?>"
                    alt="Current News Image">
            <?php else: ?>
                <div class="no-image">
                    <span>No image available</span>
                </div>
            <?php endif; ?>
        </div>

        <div class="image-details">
            <h4>Current Image</h4>

            <p>
                <?php echo !empty($news['image'])
                    ? htmlspecialchars($news['image'])
                    : 'No image uploaded'; ?>
            </p>

            <span class="image-status">
                <?php echo !empty($news['image'])
                    ? 'Currently uploaded'
                    : 'No image'; ?>
            </span>
        </div>

    </div>

    <div class="upload-area">

        <label for="image" class="upload-label">
            <span class="upload-icon">↑</span>

            <strong>Upload a new image</strong>

            <span>Click to browse or choose an image from your device</span>

            <small>JPG, PNG or WEBP · Optional</small>
        </label>

        <input
            type="file"
            id="image"
            name="image"
            accept="image/jpeg,image/png,image/webp">

    </div>

</div>

       

        <button type="submit">Update News</button>

    </form>

</main>

</body>
</html>
