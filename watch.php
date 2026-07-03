<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$file = $_GET['video'] ?? '';

if (!file_exists($file)) {
    die("Video not found");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Watch</title>

<style>
body {
  margin: 0;
  background: black;
}

video {
  width: 100%;
  height: 100vh;
  background: black;
}

.back {
  position: fixed;
  top: 10px;
  left: 10px;
  background: rgba(255,255,255,0.2);
  padding: 8px;
  border-radius: 6px;
  color: white;
  text-decoration: none;
}
</style>
</head>

<body>

<a class="back" href="index.php">⬅ Back</a>

<video controls autoplay>
  <source src="stream.php?file=<?php echo urlencode($file); ?>" type="video/mp4">
</video>

</body>
</html>