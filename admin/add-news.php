<?php 
require 'protect.php';
require '../config/db_connection.php';

$error = '';
$succes='';

$uploadDir='../uploads/news/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir,0777,true);
}
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $title_en=$_POST['title_en'];
    $title_ps=$_POST['title_ps'];
    $title_fa=$_POST['title_fa'];

    $body_en=$_POST['body_en'];
    $body_ps=$_POST['body_ps'];
    $body_fa=$_POST['body_fa'];

    $date=$_POST['date'];

    $imageName=null;
    if(!empty($_FILES['image']['name'])) {
        $imageName = time().'_'.basename($_FILES['image']['name']);
        $targetFile=$uploadDir.$imageName;
    
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            # code...
            $error = 'image upload faild!';
        }
    }
    if (empty($error)) {
        # code...
        $stmt=$pdo->prepare("insert into news(title_en,title_ps,title_fa,content_en,content_ps,content_fa,image,created_at)
        values (?,?,?,?,?,?,?,?)");

        $stmt->execute([$title_en,$title_ps,$title_fa,$body_en,$body_ps,$body_fa,$imageName,$date]);

        $succes='news has benn uploaded succefully.';
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/admin.css">
   <script defer src="assets/javascript/admin.js"></script>
    <title>Applications</title>
 </head>
 <body>
    <?php include 'partials/admin-header.php'  ?>
    <?php include 'partials/admin-sidebar.php'  ?>
<?php include __DIR__ .'/partials/head.php';?>
     <main class="admin-container container news-form">
    <h1><i class="fa-solid fa-file-circle-plus"></i> Add new news</h1>
    <?php if ($succes): ?> <div id="successPopup" class="popup-message popup-success">
    <?php echo htmlspecialchars($succes); ?> </div> <?php endif; ?>
    <?php if ($error): ?> <div id="errorPopup" class="popup-message popup-error">
    <?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <h3>English</h3>
        <lab for="title_en">Titel (EN)</lab>
        <input type="text" name="title_en" required>
        <lab for="body_en">Body (EN)</lab>
       <textarea name="body_en" id="body_en" required></textarea>

       <h3>Pashto</h3>
        <lab for="title_ps">Titel (پشتو)</lab>
        <input type="text" name="title_ps" required dir="rtl">
        <lab for="body_ps">Body (پشتو)</lab>
       <textarea name="body_ps" id="body_ps" required dir="rtl"></textarea>

       <h3>Dari</h3>
        <lab for="title_dr">Titel (دری)</lab>
        <input type="text" name="title_fa" required dir="rtl">
        <lab for="body_dr">Body (دری)</lab>
       <textarea name="body_fa" id="body_fa" required dir="rtl"></textarea>

        <lab for="date">Date</lab>
        <input type="date" name="date" required>

        <label for="image">Image</label>
        <input type="file" name="image" required>

        <button type="submit"><i class="fa-solid fa-circle-check"></i> Publish News</button>
       
         </form>
    </main>
    
    </body>
    </html>
