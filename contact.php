<?php require __DIR__ .'/config/language.php';?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title><?php echo __t('contact.titel',$t,'contact us');?></title>
    <link rel="stylesheet" href="assets/css/style.css">
     <link rel="stylesheet" href="assets/css/mediaquery.css">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php include __DIR__ .'/partials/nav.php';?>
 <main class="contact container">
      
        <h1><?php echo __t('contact.titel',$t);?></h1>
        <p class="intro"><?php echo __t('contact.subtitel',$t);?></p>
        
       <section class="contact-info">
        <h2><?php echo __t('contact.info',$t);?></h2>
       <ul>
        <li><?php echo __t('contact.address',$t);?></li>
        <li><?php echo __t('contact.email',$t);?></li>
        <li><?php echo __t('contact.phone',$t);?></li>
       </ul>
       </section>
       <section class="map">
       <h2><?php echo __t('contact.map',$t);?></h2>
       <iframe src="" frameborder="0" width="100%" height="300px"></iframe>
       </section>
       <section class="contact-form">
        <h2><?php echo __t('contact.fromtitle',$t);?></h2>
       <div class="form-div">
         <form post="" action="">

             <div class="name">
            <label for="name"><?php echo __t('contact.name',$t);?></label>
            <input type="text" name="name"  required>
            </div>

            <div class="email">
                <label for="email"><?php echo __t('contact.fromEmail',$t);?></label>
                <input type='email' name="email"  required>
            </div>
         

           <div class="message">
             <label for="message"><?php echo __t('contact.message',$t);?></label>
            <textarea type="text" name="message" rows="7" required sizeof></textarea>
           </div>
            <button type="submit" class="cta"><?php echo __t('contact.send',$t);?></button>
        </form>
       </div>
       </section>
</main>
<?php include __DIR__ .'/partials/footer.php';?>
</body>