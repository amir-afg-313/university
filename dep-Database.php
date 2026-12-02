<?php require __DIR__ .'/config/language.php';?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __t('dep.database.title',$t,'Software Engeninering')?></title>
    <link rel="stylesheet" href="assets/css/style.css">
     <link rel="stylesheet" href="assets/css/mediaquery.css">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php include __DIR__ .'/partials/nav.php';?>
<?php include __DIR__ .'/partials/head.php';?>
 <main class="dep-page">
        <section class="d-hero">
            <img class="d-hero-img hero-pic" src="assets/images/bg (4).jpg" alt="dept-hero-pic">
            <div class="d-hero_text">
                <h1><?php echo __t('dep.database.title',$t,'About Computer Science Acadmy');?></h1>
            </div>
            
        </section>
        <section class="d-content container">
    
         <h2 class="title"><?php echo __t('dep.database.title',$t,"your are wellcome"); ?></h2>
         <p class="message"><?php echo __t('dep.database.desc',$t); ?></p>
          <h2 class="subject-heading"><i class="fa-solid fa-book-open"></i> <?php echo __t('subjects',$t); ?></h2>
         <ul class="subject-list">
        <?php
       for ($i=0; $i <7; $i++) {
        $key="database.subject{$i}";
        if(isset($t[$key])){
            echo "<li>". __t($key,$t). "</li>";
        }
       }
         ?>
         </ul>
        </section>
        
</maina>
<?php include __DIR__ .'/partials/footer.php';?>
</body>