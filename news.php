<?php require __DIR__ .'/config/language.php';?>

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
    <main class="news-page container">
         <h1><?php echo __t('news.title',$t);?></h1>
        <p class="intro"><?php echo __t('news.intro',$t);?></p>
        <div class="news-grid">
            <article>
                <img src="assets/images/pic1 (1).jpg" alt="news-img2" class="news-img">
                <div class="news-content">
                    <h3><?php echo __t('news.item1.title',$t); ?></h3>
                    <p><?php echo __t('news.item1.desc',$t); ?></p>
                    <p class="date"><?php echo __t('news.item1.date',$t); ?></p>
                    <a href="news-details.php?id=1" class="news-btn"><?php echo __t('news.readmore',$t); ?></a>
                </div>
            </article>
             <article>
                <img src="assets/images/pic1 (2).jpg" alt="news-img2" class="news-img">
                <div class="news-content">
                    <h3><?php echo __t('news.item2.title',$t); ?></h3>
                    <p><?php echo __t('news.item2.desc',$t); ?></p>
                    <p class="date"><?php echo __t('news.item2.date',$t); ?></p>
                    <a href="news-details.php?id=2" class="news-btn"><?php echo __t('news.readmore',$t); ?></a>
                </div>
            </article>
             <article>
             <img src="assets/images/pic1 (3).jpg" alt="news-img3" class="news-img">
                <div class="news-content">
                    <h3><?php echo __t('news.item3.title',$t); ?></h3>
                    <p><?php echo __t('news.item3.desc',$t); ?></p>
                    <p class="date"><?php echo __t('news.item3.date',$t); ?></p>
                    <a href="news-details.php?id=3" class="news-btn"><?php echo __t('news.readmore',$t); ?></a>
                </div>
            </article>
        </div>
    </main>
    <?php include __DIR__ .'/partials/footer.php';?>
</body>
</html>