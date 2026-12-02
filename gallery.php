<?php require __DIR__ .'/config/language.php';?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo __t('gallery.subtitle',$t); ?>">
    <title><?php echo __t('gallery.titel',$t,'Gallery');?></title>
    <link rel="stylesheet" href="assets/css/style.css">
     <link rel="stylesheet" href="assets/css/mediaquery.css">
    <link  rel="icon" type="image/x-icon" href="assets/images/Logo.png">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php include __DIR__ .'/partials/nav.php';?>
<?php include __DIR__ .'/partials/head.php';?>
    <main class="gallery-page container">
         <h1><?php echo __t('gallery.title',$t,'University gallery');?></h1>
        <p class="intro"><?php echo __t('gallery.subtitle',$t,'Explore our compus life and event');?></p>
        <div class="gallery-grid ">
        <?php
        $galleryitems=[
            ['image'=>'assets/images/item (8).jpg','title'=>__t('gallery.item1',$t,'without darkness there can not be light')],
            ['image'=>'assets/images/item (2).jpg','title'=>__t('gallery.item2',$t,'Start whare you are')],
            ['image'=>'assets/images/item (3).jpg','title'=>__t('gallery.item3',$t,'use what you have')],
            ['image'=>'assets/images/item (4).jpg','title'=>__t('gallery.item4',$t,'Do what you can')],
            ['image'=>'assets/images/item (5).jpg','title'=>__t('gallery.item5',$t,'it is hard, but i am not easy either.')],
            ['image'=>'assets/images/item (6).jpg','title'=>__t('gallery.item6',$t,'if i am strong, i will get over it')],

            ];
            foreach($galleryitems as $item){
              echo '<div class="gallery-items">
             <img src="'.$item['image'].'" alt="'.$item['title'].'">
             <div class="gallery-overlay">
             <h3>'.$item['title'].'</h3>
             </div>
              </div>';
            }
         ?>
        </div>
    </main>
    <?php include __DIR__ .'/partials/footer.php';?>
</body>
</html>