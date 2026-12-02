<?php

require '../config/db_connection.php';


$stmt = $pdo->query('SELECT * FROM news order by created_at desc');
$news= $stmt->fetchAll(PDO::FETCH_ASSOC);

 ?>
 <!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/admin.css">
    <script defer src="assets/javascript/admin.js"></script>
    <title>All news</title>
 </head>
 <body>
    <?php include 'partials/admin-header.php'  ?>
    <?php include 'partials/admin-sidebar.php'  ?>
    <?php include __DIR__ .'/partials/head.php';?>
    <main class="admin-container container">
    <h1> Manage News</h1>
   <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 1): ?>

    <div class="success-alert" id="successAlert">

        <div class="success-icon">
            <i class="fa-solid fa-check"></i>
        </div>

        <div class="success-content">
            <strong>Success!</strong>
            <p>News deleted successfully.</p>
        </div>


    </div>

<?php endif; ?>

   <?php if(count($news)> 0):?>
    <table class="table">
    <thead>
    <tr>
      <th><i class="fa-solid fa-hashtag"></i> ID</th>
    <th><i class="fa-solid fa-heading"></i>  Title</th>
     <th><i class="fa-solid fa-image"></i> Image</th>
    <th><i class="fa-solid fa-calendar-days"></i> Date</th>
        <th><i class="fa-solid fa-sliders"></i> Actions</th>
    </tr>
    </thead>
<tbody>
   <?php foreach ($news as $item) : ?>
   <tr>
      <td><?php echo htmlspecialchars($item['id']);?></td>
      <td><?php echo htmlspecialchars($item['title_en']);?></td>
      <td>
         <?php if($item['image']): ?>
            <img src="../uploads/news/<?php echo $item['image'];?>" width="60px">
            <?php else: ?>
            <?php endif; ?>
      </td>
      <td><?php echo date("Y-m-d H:i",strtotime($item['created_at'])); ?></td>
      <td ">
        <div class="action-buttons">

    <!-- Edit Button -->
    <a class="btn-sm edit"
       href="edit-news.php?id=<?php echo (int)$item['id']; ?>"
       title="Edit News">

        <i class="fa-solid fa-edit"></i>

    </a>


    <!-- Delete Button -->
    <form action="delete-news.php"
          method="POST"
          onsubmit="return confirm('Are you sure you want to delete this news?');">

        <input type="hidden"
               name="id"
               value="<?php echo (int)$item['id']; ?>">

        <button type="submit"
                class="btn-sm delete"
                title="Delete News">

            <i class="fa-solid fa-trash"></i>

        </button>

    </form>

</div>
      </td>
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
