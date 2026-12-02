<?php require __DIR__ .'/config/language.php';?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo __t('about.title',$t,'University');?></title>
    <link rel="stylesheet" href="assets/css/style.css">
     <link rel="stylesheet" href="assets/css/mediaquery.css">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php include __DIR__ .'/partials/nav.php';?>
<?php include __DIR__ .'/partials/head.php';?>
 <main class="about-page">
        <section class="about-hero">
            <img class="about-hero-img hero-pic" src="assets/images/bg (1).webp" alt="hero-pic">
            <div class="about-hero_text">
                <h1><?php echo __t('about.title',$t,'About Computer Science Acadmy');?></h1>
            </div>
        </section>
        <section class="about-content container">
       <article>
         <h2 class="title"><i class="fa-solid fa-laptop-code"></i><?php echo __t('about.title',$t,"your are wellcome"); ?></h2>
        
                <p class="message"><?php echo __t('about.subtitle',$t); ?></p>
       </article>
        <article>
            <h2><i class="fa-solid fa-bullseye"></i> <?php echo __t('about.mission.title',$t);?></h2>
            <p class="message"><?php echo __t('about.mission.text',$t); ?></p>
        </article>
        <article>
            <h2><i class="fa-solid fa-eye"></i> <?php echo __t('about.Vission.title',$t);?></h2>
            <p class="message"><?php echo __t('about.Vission.text',$t); ?></p>
        </article>
        <article>
            <h2><i class="fa-solid fa-gem"></i><?php echo __t('about.cvalues.title',$t);?></h2>
            <p class="message"><?php echo __t('about.cvalues.text',$t); ?></p>
        </article>
        </section>
</maina>
<?php include __DIR__ .'/partials/footer.php';?>
</body>