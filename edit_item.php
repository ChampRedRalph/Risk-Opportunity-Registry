<?php
require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM registry WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$item) { die("Entry not found."); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? 'Risk';
    $title = trim($_POST['title'] ?? '');
    $owner = trim($_POST['owner'] ?? '');
    $status = trim($_POST['status'] ?? 'Open');
    $impact = intval($_POST['impact'] ?? 1);
    $likelihood = intval($_POST['likelihood'] ?? 1);
    $mitigation = trim($_POST['mitigation'] ?? '');

    if ($title === '') $errors[] = "Title is required.";
    if ($impact < 1 || $impact > 5) $errors[] = "Impact must be 1-5.";
    if ($likelihood < 1 || $likelihood > 5) $errors[] = "Likelihood must be 1-5.";

    if (!$errors) {
        $stmt = $conn->prepare("UPDATE registry SET type=?, title=?, owner=?, status=?, impact=?, likelihood=?, mitigation=? WHERE id=?");
        $stmt->bind_param("ssssissi", $type, $title, $owner, $status, $impact, $likelihood, $mitigation, $id);
        $stmt->execute();
        header("Location: registry.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Risk & Opportunity Registry (Mock)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Registry Mock</a>
    <div class="d-flex">
      <a class="btn btn-outline-light btn-sm me-2" href="registry.php">Registry</a>
      <a class="btn btn-outline-warning btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">

<h3 class="mb-3">Edit Entry</h3>
<?php if ($errors): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<form method="post" action="edit_item.php?id=<?= $id ?>" class="bg-white p-3 rounded shadow-sm">
  <div class="row g-3">
    <div class="col-md-3">
      <label class="form-label">Type</label>
      <select name="type" class="form-select">
        <?php foreach(['Risk','Opportunity'] as $t): ?>
          <option <?= $item['type']===$t ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-9">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($item['title']) ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Owner</label>
      <input type="text" name="owner" class="form-control" value="<?= htmlspecialchars($item['owner']) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <?php foreach(['Open','Monitoring','Mitigated','Closed'] as $st): ?>
          <option <?= $item['status']===$st ? 'selected' : '' ?>><?= $st ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label">Impact (1-5)</label>
      <input type="number" name="impact" class="form-control" min="1" max="5" value="<?= (int)$item['impact'] ?>">
    </div>
    <div class="col-md-2">
      <label class="form-label">Likelihood (1-5)</label>
      <input type="number" name="likelihood" class="form-control" min="1" max="5" value="<?= (int)$item['likelihood'] ?>">
    </div>
    <div class="col-md-12">
      <label class="form-label">Mitigation / Notes</label>
      <textarea name="mitigation" class="form-control" rows="3"><?= htmlspecialchars($item['mitigation']) ?></textarea>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-outline-secondary" href="registry.php">Cancel</a>
  </div>
</form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

