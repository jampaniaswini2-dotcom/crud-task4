<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Add Post</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h2>Add Post</h2>

<form method="POST">
  <input type="text" name="title" class="form-control mb-2" placeholder="Enter title">
  <textarea name="content" class="form-control mb-2" placeholder="Enter content"></textarea>
  <button name="submit" class="btn btn-primary">Add Post</button>
</form>

<?php
if(isset($_POST['submit'])){
  $title = $_POST['title'];
  $content = $_POST['content'];

  if(empty($title) || empty($content)){
    echo "<p style='color:red;'>All fields required!</p>";
  } else {
    $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $content);
    $stmt->execute();

    echo "<p style='color:green;'>Post Added!</p>";
  }
}
?>

</div>
</body>
</html>