<?php
// Show errors (VERY IMPORTANT for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get all mp4 videos from folder
$videos = glob(__DIR__ . "/videos/*.mp4");
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Mini Netflix1</title>

  <style>
    body {
      margin: 0;
      background: #000;
      color: #fff;
      font-family: Arial, sans-serif;
    }

    h1 {
      padding: 20px;
    }

    .grid {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      padding: 20px;
    }

    .card {
      width: 200px;
      background: #111;
      padding: 10px;
      border-radius: 10px;
    }

    video {
      width: 100%;
      border-radius: 8px;
    }

    a {
      color: white;
      text-decoration: none;
    }

    .empty {
      padding: 20px;
      color: red;
    }
  </style>
</head>

<body>

<h1>🎬 My Mini Netflix</h1>

<?php if (empty($videos)): ?>
  <div class="empty">
    ⚠️ No videos found! Put .mp4 files inside <b>videos</b> folder.
  </div>
<?php endif; ?>

<div class="grid">

<?php foreach ($videos as $video): ?>
  <div class="card">

    <a href="watch.php?video=<?php echo urlencode($video); ?>">

      <video muted>
        <source src="<?php echo str_replace(__DIR__, '', $video); ?>" type="video/mp4">
      </video>

      <p><?php echo basename($video); ?></p>

    </a>

  </div>
<?php endforeach; ?>

</div>

</body>
</html>