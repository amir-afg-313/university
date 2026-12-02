<?php require __DIR__ .'/config/language.php';
include __DIR__ .'/partials/head.php';

$id=$_GET['id'] ?? 'null';

if(!$id || !isset($t[$id.'.title'])){
    $title= __t('announcments.title',$t,'Annoumcement not found');
    $body='Sory this announcement does not exist.';
}
else{
    $title=__t($id.'.title',$t);
    $body=__t($id.'.body',$t);
}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title;?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
<?php include __DIR__ .'/partials/nav.php';?>
<main class="container">
<article class='announcement-details'>
 <h1><?php echo $title; ?></h1>
 <p><?php echo $body; ?></p>
 <a href="index.php" class="back-link"><?php echo __t('back.home',$t,'Back to home'); ?></a>
</article>
</main>
<?php include __DIR__ .'/partials/footer.php';?>
</body>