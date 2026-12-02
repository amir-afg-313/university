<?php require __DIR__ .'/config/language.php';
 include __DIR__ .'/partials/head.php';

$id=isset($_GET['id'])? intval($_GET['id']):1;
$newsData=[
    1=>[
        'titel'=> __t('news.item1.title',$t) ,
        'date'=> __t('news.item1.date',$t) ,
        'image'=>'assets/images/pic1 (1).jpg',
        'content'=> __t('news.item1.desc',$t) ,

    ],
    2=>[
        'titel'=> __t('news.item2.title',$t) ,
        'date'=> __t('news.item2.date',$t) ,
        'image'=>'assets/images/pic1 (2).jpg',
        'content'=> __t('news.item2.desc',$t) ,

    ],
    3=>[
        'titel'=> __t('news.item3.title',$t) ,
        'date'=> __t('news.item3.date',$t) ,
        'image'=>'assets/images/pic1 (3).jpg',
        'content'=> __t('news.item3.desc',$t) ,

    ]
];
$article=$newsData[$id] ?? $newsData[1];

    ?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $article['titel'];?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php include __DIR__ .'/partials/nav.php';?>
<main class="news-details container">
 <h1><?php echo $article['titel'];?></h1>
 <p class="news-date"><?php echo $article['date'];?></p>
 <img class="news-image" src="<?php echo $article['image'];?>" alt="news-image">
 <div class="news-details-content">
    <p><?php echo $article['content'];?></p>
 </div>
 <a href="news.php" class="back-link"><?php echo __t('back.home',$t,'Back to home'); ?></a>

</main>
<?php include __DIR__ .'/partials/footer.php';?>
</body>