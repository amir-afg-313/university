<?php
require'protect.php';
require '../config/db_connection.php';


$stmt = $pdo->query('SELECT * FROM applications order by created_at desc');
$applications= $stmt->fetchAll(PDO::FETCH_ASSOC);

 ?>
 <!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/admin.css">
    <title>Applications</title>
 </head>
 <body>
    <?php include 'partials/admin-header.php'  ?>
    <?php include 'partials/admin-sidebar.php'  ?>
    <?php include __DIR__ .'/partials/head.php';?>
    <main class="admin-container container">
    <h1><i class="fa-solid fa-file-circle-check"></i>  Submitted Applications</h1>
   <?php if(count($applications)> 0):?>
    <table class="table">
    <thead>
    <tr>
      <th><i class="fa-solid fa-hashtag"></i>number</th>
    <th><i class="fa-solid fa-user"></i> Full name</th>
     <th><i class="fa-solid fa-phone"></i> Phone</th>
    <th><i class="fa-solid fa-envelope"></i> Email</th>
    <th><i class="fa-solid fa-building-columns"></i> Department</th>
    <th><i class="fa-solid fa-image"></i>Photo</th>
    <th><i class="fa-solid fa-file-image"></i>Transcritpt</th>
    <th><i class="fa-solid fa-calendar-days"></i>Date</th>
    </tr>
    </thead>
<tbody>
   <?php foreach ($applications as $index => $app) : ?>
   <tr>
      <td><?php echo $index+1; ?></td>
      <td><?php echo htmlspecialchars($app['fullname']);?></td>
      <td><?php echo htmlspecialchars($app['phone']);?></td>
      <td><?php echo htmlspecialchars($app['email']);?></td>
      <td><?php echo htmlspecialchars($app['department']);?></td>
      <td>
         <?php if($app['photo']): ?>
            <a href="../<?php echo htmlspecialchars($app['photo'])?>" class="download_link" target="_blank"><i class="fa-solid fa-eye"></i></a>
            <?php else: ?>
            <?php endif; ?>
      </td>
       <td>
         <?php if($app['transcript']): ?>
            <a href="../<?php echo htmlspecialchars($app['transcript'])?>" class="download_link" target="_blank"><i class="fa-solid fa-file-image"></i> </a>
            <?php else: ?>
            <?php endif; ?>
      </td>
      <td><?php echo date("Y-m-d H:i",strtotime($app['created_at'])); ?></td>
   </tr>
   <?php endforeach; ?>
</tbody>
    </table>
   <?php else:?>
      <p class="no-data"> NO applications submitted yet.</p>
    <?php endif; ?>
    </main>
 </body>
 </html> 
