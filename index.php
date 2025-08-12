<?php
include 'db.php';

// Handle create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO items (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $description);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
        exit;
    }
}

// Read items
$items = $conn->query("SELECT * FROM items ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Simple PHP CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h1 class="mb-4">Simple PHP CRUD</h1>

    <div class="card mb-4">
      <div class="card-body">
        <form method="POST" class="row g-2">
          <div class="col-md-4">
            <input required name="name" class="form-control" placeholder="Item name">
          </div>
          <div class="col-md-6">
            <input name="description" class="form-control" placeholder="Item description">
          </div>
          <div class="col-md-2">
            <button name="add" class="btn btn-primary w-100">Add Item</button>
          </div>
        </form>
      </div>
    </div>

    <table class="table table-striped">
      <thead><tr><th>#</th><th>Name</th><th>Description</th><th>Created</th><th>Actions</th></tr></thead>
      <tbody>
        <?php while ($row = $items->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td>
              <a class="btn btn-sm btn-secondary" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
              <a class="btn btn-sm btn-danger" href="delete.php?id=<?= $row['id'] ?>"
                 onclick="return confirm('Delete this item?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
