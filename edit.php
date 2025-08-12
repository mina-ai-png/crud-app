<?php
include 'db.php';
if (!isset($_GET['id'])) { header('Location: index.php'); exit; }
$id = intval($_GET['id']);

// handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    if ($name !== '') {
        $stmt = $conn->prepare("UPDATE items SET name = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $description, $id);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
        exit;
    }
}

// fetch item
$stmt = $conn->prepare("SELECT id, name, description FROM items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();
if (!$item) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Item</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h2>Edit Item <?= htmlspecialchars($item['id']) ?></h2>
    <form method="POST" class="mt-3">
      <div class="mb-2">
        <input name="name" required class="form-control" value="<?= htmlspecialchars($item['name']) ?>">
      </div>
      <div class="mb-2">
        <input name="description" class="form-control" value="<?= htmlspecialchars($item['description']) ?>">
      </div>
      <button class="btn btn-primary">Update</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</body>
</html>
