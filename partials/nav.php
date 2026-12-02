
<?php
$current=basename($_SERVER['PHP_SELF']);  
function link_with_lang($file,$lang){
    return $file.'?lang='.urlencode($lang);
}

?>
<header class="site-header header">
    <div class="container nav-row" >
        <a href="<?php echo link_with_lang('index.php',$lang);?>" class="brand">
        <img src="assets\images\Logo.png" class="logo" alt="logo" width='100px'>
        <span><?php echo __t('site.name',$t,'University');?></span></a>
        <nav id="mainNav" class="nav">
            <a href="<?php echo link_with_lang('index.php',$lang);?>" class="<?php echo $current=='index.php'?'active':''; ?>">
            <?php echo __t('nav.home',$t,'HOME'); ?>
            </a>
           <a href="<?php echo link_with_lang('about.php',$lang);?>" class="<?php echo $current=='about.php'?'active':''; ?>">
            <?php echo __t('nav.about',$t,'About'); ?></a>
           <div class="drop-down">
            <a href="#" class="department"><i class="fa-solid"></i><?php echo __t('nav.depts',$t,'Departments'); ?></a>
            <div class="dropdown-content">
                <a href="dep-SoftEng.php" class="<?php echo $current=='dep-SoftEng.php'?'active':''; ?>">
                     <i class="fa-solid fa-laptop-code"></i>
                <?php echo __t('dep.SoftEng',$t); ?></a>
                <a href="dep-Network.php" class="<?php echo $current=='dep-Network.php'?'active':''; ?>">
                     <i class="fa-solid fa-network-wired"></i>
                <?php echo __t('dep.Network',$t); ?></a>
                <a href="dep-Database.php" class="<?php echo $current=='dep-Database.php'?'active':''; ?>">
                     <i class="fa-solid fa-database"></i>
                <?php echo __t('dep.database',$t); ?></a>
                <a href="dep-AI.php" class="<?php echo $current=='dep-AI.php'?'active':''; ?>">
                     <i class="fa-solid fa-brain"></i>
                <?php echo __t('dep.AI',$t); ?></a>
                <a href="dep-Math.php" class="<?php echo $current=='dep-Math.php'?'active':''; ?>">
                     <i class="fa-solid fa-calculator"></i>
                <?php echo __t('dep.Math',$t); ?></a>
            </div>
           </div>
           
           <a href="<?php echo link_with_lang('admission.php',$lang);?>"><?php echo __t('nav.admissions',$t,'Admissions'); ?></a>
           <a href="<?php echo link_with_lang('news.php',$lang);?>"><?php echo __t('nav.news',$t,'News'); ?></a>
           <a href="gallery.php"><?php echo __t('nav.gallary',$t,'Gallery'); ?></a>
           <a href="contact.php"><?php echo __t('nav.contact',$t,'Contects'); ?></a>
           <div class="lang-switch">
           
            <a href="?lang=en"><?php echo __t('lang.en',$t,'EN'); ?></a>
            <a href="?lang=ps"><?php echo __t('lang.ps',$t,'PS'); ?></a>
            <a href="?lang=fa"><?php echo __t('lang.fa',$t,'FA'); ?></a>
           </div>

        </nav>
        <button class="btn-mobile-nav">
          <img src="assets/images/menue.svg" alt="" class="icon-mobile-nav menue-icon">
          <img src="assets/images/close.svg" alt="" class="icon-mobile-nav close-icon">
        </button>
    </div>
</header>