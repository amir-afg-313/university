<?php require __DIR__ .'/config/language.php';?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title><?php echo __t('apply.title',$t,'Admission title');?></title>
    <link rel="stylesheet" href="assets/css/style.css">
     <link rel="stylesheet" href="assets/css/mediaquery.css">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php include __DIR__ .'/partials/nav.php';?>
<?php include __DIR__ .'/partials/head.php';?>
 <main class="container admission apply-page">
      
        <h1><?php echo __t('apply.title',$t);?></h1>
        <p class="itro"><?php echo __t('apply.intro',$t);?></p>
        <section class="apply-form">
        <form action="submitApplication.php" method="POST" enctype="multipart/form-data">
         <div class="name">
           <label for="fullname"><?php echo __t('apply.fullname',$t) ?></label>
          <input type="text" name="fullname" id="fullname" required>
         </div>

          <div class="email">
             <label for="email"><?php echo __t('apply.email',$t) ?></label>
          <input type="email" name="email" id="email" required>
          </div>

           <div class="phone">
            <label for="phone"><?php echo __t('apply.phone',$t) ?></label>
          <input type="number" name="phone" id="phone" required>
           </div>

          <div class="department">
            <label for="department"><?php echo __t('apply.department',$t) ?></label>
          <select name="department" id="department" required>
            <option value="software"><?php echo __t('dep.SoftEng',$t) ?></option>
             <option value="network"><?php echo __t('dep.Network',$t) ?></option>
              <option value="database"><?php echo __t('dep.database',$t) ?></option>
               <option value="AI"><?php echo __t('dep.AI',$t) ?></option>
          </select>
          </div>
      
         <div class="NID">
          <label for="NID"><?php echo __t('apply.photo',$t) ?></label>
          <input type="file" name="NID" id="NID" accept="image/*" required>
        </div>

        <div class="transcript">
          <label for="transcript"><?php echo __t('apply.transcript',$t) ?></label>
          <input type="file" name="transcript" id="transcript" accept="image/*" required>
        </div>
        <button type="submit" class="cta"><?php echo __t('apply.submit',$t) ?></button>
        </form>
        </section>
     
</main>
 <?php if (isset($_GET['success'])&& $_GET['success']=='1'):?>
        <div class="popup-overlay" id="successPopup">
         <div class="popup-box">
          <div class="popup-icon">✔</div>
          <h2><?php echo __t('apply.success',$t); ?></h2>
          <p><?php echo __t('apply.thankyou',$t); ?></p>
          <button type="button" onclick="closePopup()"><?php echo __t('apply.OK',$t); ?></button>
         </div>
        </div>
        <?php endif ?>

        <?PHP if(isset($_GET['error'])):?>
           <div class="popup-overlay" id="errorPopup">
         <div class="popup-box">
          <div class="popup-iconerror">❌</div>
          <h2><?php echo __t('apply.error',$t); ?></h2>
          <p><?php echo __t('apply.tryagain',$t); ?></p>
          <button type="button" onclick="closePopup()"><?php echo __t('apply.OK',$t); ?></button>
         </div>
        </div>
        <?php endif ?>
<?php include __DIR__ .'/partials/footer.php';?>
</body>