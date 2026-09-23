<?php require __DIR__ .'/config/language.php';?>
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
<?php include __DIR__ .'/partials/nav.php';?>
    <main>
        <section class="hero">

            <div class="hero_text">
                <h1><?php echo __t('hero.titel',$t,'Welcome to Computer Science faculity');?></h1>
                <p><?php echo __t('hero.tagline',$t,'Quality Education for every one.');?></p>
                
            </div>
            <a href="#"><?php echo __t('cta.learnmore',$t,'Learn More');?></a>
        </section>
        <section class="chancellor container">
        <h2 class="title"><?php echo __t('chancellor.title',$t,"Chancellor's Message"); ?></h2>
                <div class="message_box">
                <div class="img-wrapper"><img src="assets/images/chancellor.jpg" alt="chancellor pic" class="chancellor-img"></div>
                <p class="message"><?php echo __t('chancellor.message',$t,""); ?></p>
                </div>
        </section>
        <section class="announcements container">
        <h2><?php echo __t('announcments.title',$t);?></h2>
        <ul>
            <li id="ann1"><a href="details.php?id=ann1"><?php echo __t('ann1.title',$t);?></a></li>
            <li id="ann2"><a href="details.php?id=ann2"><?php echo __t('ann2.title',$t);?></a></li>
            <li id="ann3"><a href="details.php?id=ann3"><?php echo __t('ann3.title',$t);?></a></li>
            <li id="ann4"><a href="details.php?id=ann4"><?php echo __t('ann4.title',$t);?></a></li>
           
        </ul>
        <section class="news container">
          <h2><?php echo __t('news.title',$t);?></h2>
        
       <div class="news-grid">
        <article>
            <img src="assets/images/pic1 (1).jpg" alt="news-img2" class="news-img">
           <div class="news-content">
            <span class="news-date">2026.6.1</span>
             <a href="news-details.php?id=1"><?php echo __t('news1.title',$t); ?></a>
            <p><?php echo __t('news1.desc',$t); ?></p>
           </div>
        </article>
      
        <article>
            <img src="assets/images/pic1 (2).jpg" alt="news-img2" class="news-img">
           <div class="news-content">
            <span class="news-date">2026.6.1</span>
             <a href="news-details.php?id=2"><?php echo __t('news2.title',$t); ?></a>
            <p><?php echo __t('news2.desc',$t); ?></p>
           </div>
        </article>
        <article>
            <img src="assets/images/pic1 (3).jpg" alt="news-img3" class="news-img">
           <div class="news-content">
            <span class="news-date">2026.6.1</span>
             <a href="news-details.php?id=3"><?php echo __t('news3.title',$t); ?></a>
            <p><?php echo __t('news3.desc',$t); ?></p>
           </div>
        </article>
       </div>
        </section>
    </main>
    <?php include __DIR__ .'/partials/footer.php';?>
</body>
</html>