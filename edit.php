<?php include "config.php"; ?>

<?php
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Edit Post</h2>

<form method="POST">
  <input type="text" name="title" value="<?= $data['title'] ?>" class="form-control mb-2">
  <textarea name="content" class="form-control mb-2"><?= $data['content'] ?></textarea>
  <button name="update" class="btn btn-success">Update</button>
</form>

<?php
if(isset($_POST['update'])){
  $title = $_POST['title'];
  $content = $_POST['content'];

  $stmt = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
  $stmt->bind_param("ssi", $title, $content, $id);
  $stmt->execute();

  header("Location: index.php");
}
?>

</div>
</body>
</html>