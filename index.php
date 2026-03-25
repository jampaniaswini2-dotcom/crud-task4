<?php
include "config.php";
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>All Posts</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h2>All Posts</h2>
<a href="create.php" class="btn btn-primary mb-3">Add Post</a>
<a href="logout.php" class="btn btn-secondary mb-3">Logout</a>

<form method="GET" class="mb-3">
  <input type="text" name="search" class="form-control" placeholder="Search title..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
</form>

<?php
$limit = 5;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

if(isset($_GET['search']) && $_GET['search'] != ""){
    $search = $_GET['search'];
    $stmt = $conn->prepare("SELECT * FROM posts WHERE title LIKE ? LIMIT ? OFFSET ?");
    $searchParam = "%".$search."%";
    $stmt->bind_param("sii", $searchParam, $limit, $offset);
} else {
    $stmt = $conn->prepare("SELECT * FROM posts LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "<p>No posts found!</p>";
}

while($row = $result->fetch_assoc()){
?>
<div class="card mb-3">
  <div class="card-body">
    <h5><?= htmlspecialchars($row['title']) ?></h5>
    <p><?= htmlspecialchars($row['content']) ?></p>
    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
  </div>
</div>
<?php } ?>

<?php
if(isset($_GET['search']) && $_GET['search'] != ""){
    $stmt2 = $conn->prepare("SELECT COUNT(*) as count FROM posts WHERE title LIKE ?");
    $stmt2->bind_param("s", $searchParam);
} else {
    $stmt2 = $conn->prepare("SELECT COUNT(*) as count FROM posts");
}
$stmt2->execute();
$total = $stmt2->get_result()->fetch_assoc()['count'];
$pages = ceil($total / $limit);
?>

<nav>
<ul class="pagination">
<?php for($i=1; $i<=$pages; $i++){ ?>
<li class="page-item <?= ($i==$page)?'active':'' ?>">
  <a class="page-link" href="?<?php if(isset($search)) echo "search=".urlencode($search)."&"; ?>page=<?= $i ?>"><?= $i ?></a>
</li>
<?php } ?>
</ul>
</nav>

</div>
</body>
</html>