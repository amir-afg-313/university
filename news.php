<?php 
require __DIR__ .'/config/language.php';
require __DIR__ .'/config/db_connection.php';
$currentLang=$lang;
$titleField="title_".$currentLang;
$contentField="content_".$currentLang;
$stmt=$pdo->prepare("select * from news");
$stmt->execute();
$newsItems=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __t('news.titel',$t,'News');?></title>
    <link rel="stylesheet" href="assets/css/style.css">
     <link rel="stylesheet" href="assets/css/mediaquery.css">
    <link  rel="icon" type="image/x-icon" href="assets/images/Logo.png">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php include __DIR__ .'/partials/nav.php';?>
<?php include __DIR__ .'/partials/head.php';?>
    <main class="news-page container">
         <h1><?php echo __t('news.title',$t);?></h1>
        <p class="intro"><?php echo __t('news.intro',$t);?></p>
        <div class="news-grid">
            <?php 
            foreach($newsItems as $news):?>
            <article>
                <img src="uploads/news/<?php echo htmlspecialchars($news['image']);?>" alt="news-img2" class="news-img">
                <div class="news-content">
                    <h3><?php echo htmlspecialchars($news[$titleField]);?></h3>
                    <p><?php echo nl2br(htmlspecialchars($news[$contentField])) ?></p>
                    <p class="date"><?php echo date("F g,y",strtotime($news['created_at'])); ?></p>
                    <a href="news-details.php?id=1" class="news-btn"><?php echo __t('news.readmore',$t); ?></a>
                </div>
            </article>
            <?php endforeach ?>

        </div>
    </main>
    <?php include __DIR__ .'/partials/footer.php';?>
</body>
</html>