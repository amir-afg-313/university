<?php require __DIR__ .'/config/language.php';?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title><?php echo __t('admissions.title',$t,'University');?></title>
    <link rel="stylesheet" href="assets/css/style.css">
     <link rel="stylesheet" href="assets/css/mediaquery.css">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php include __DIR__ .'/partials/nav.php';?>
 <main class="admission container">
      
        <h1><?php echo __t('admissions.title',$t);?></h1>
        <p><?php echo __t('admissions.intro',$t);?></p>
        <div class="admissiom-buttons">
            <a href="assets/forms/form.pdf" class="btn download-btn" download=""><?php echo __t('admissions.download',$t) ?></a>
              <a href="apply.php" class="btn apply-btn"><?php echo __t('admissions.apply',$t) ?></a>
        </div>
        <section class="admission-section">
       <h2><?php echo __t('admissions.requirements',$t) ?></h2>
       <ul>
        <li><?php echo __t('admissions.requirements1',$t) ?></li>
         <li><?php echo __t('admissions.requirements2',$t) ?></li>
          <li><?php echo __t('admissions.requirements3',$t) ?></li>
       </ul>
        </section>
         <section class="admission-section">
       <h2><?php echo __t('admissions.process',$t) ?></h2>
       <ul>
        <li><?php echo __t('admissions.process.step1',$t) ?></li>
         <li><?php echo __t('admissions.process.step2',$t) ?></li>
          <li><?php echo __t('admissions.process.step3',$t) ?></li>
       </ul>
        </section>
        <section class="admission-section">
       <h2><?php echo __t('admissions.deadline',$t) ?></h2>
       <ul>
        <li><?php echo __t('admissions.date1',$t) ?></li>
         <li><?php echo __t('admissions.date2',$t) ?></li>
          <li><?php echo __t('admissions.date3',$t) ?></li>
       </ul>
        </section>
</main>
<?php include __DIR__ .'/partials/footer.php';?>
</body>