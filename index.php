<?php require __DIR__ .'/config/language.php';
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
    <title><?php echo __t('site.name',$t,'University');?></title>
    <link rel="stylesheet" href="assets/css/style.css">
     <link rel="stylesheet" href="assets/css/mediaquery.css">
    <link  rel="icon" type="image/x-icon" href="assets/images/Logo.png">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php include __DIR__ .'/partials/head.php';?>
<?php include __DIR__ .'/partials/nav.php';?>
    <main>
        
<section class="hero">
    <div class="hero_overlay"></div>

    <div class="hero_content">
        <div class="hero_text">
            <h1>
                <?php echo __t('hero.titel', $t, 'Welcome to Computer Science Faculty'); ?>
            </h1>

            <p>
                <?php echo __t('hero.tagline', $t, 'Quality Education for Everyone.'); ?>
            </p>
        </div>

        <a href="#about" class="hero_btn">
            <?php echo __t('cta.learnmore', $t, 'Learn More'); ?>
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

        <section class="chancellor container">
        <h2 class="title"><?php echo __t('chancellor.title',$t,"Chancellor's Message"); ?></h2>
                <div class="message_box">
                <div class="img-wrapper"><img src="assets/images/chancellor.jpg" alt="chancellor pic" class="chancellor-img"></div>
                <p class="message"><?php echo __t('chancellor.message',$t,""); ?></p>
                </div>
        </section>
        <section class="announcements container">
        <h2><?php echo __t('announcments.title',$t);?><i class="fa-solid fa-bullhorn"></i></h2>
        <ul>
            <li id="ann1"><a href="details.php?id=ann1"><?php echo __t('ann1.title',$t);?></a></li>
            <li id="ann2"><a href="details.php?id=ann2"><?php echo __t('ann2.title',$t);?></a></li>
            <li id="ann3"><a href="details.php?id=ann3"><?php echo __t('ann3.title',$t);?></a></li>
            <li id="ann4"><a href="details.php?id=ann4"><?php echo __t('ann4.title',$t);?></a></li>
           
        </ul>
        <section class="news container">
          <h2><?php echo __t('news.title',$t);?></h2>
        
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
        </section>
    </main>
    <?php include __DIR__ .'/partials/footer.php';?>
</body>
</html>