<?php
require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$search = trim($_GET['q'] ?? '');
$type = trim($_GET['type'] ?? '');

$sql = "SELECT *,
        (impact * likelihood) AS score
        FROM registry";
$where = [];
$params = [];
$types = "";

if ($search !== '') {
    $where[] = "(title LIKE ? OR owner LIKE ? OR status LIKE ?)";
    $like = "%".$search."%";
    $params += [ $like, $like, $like ];
    $types .= "sss";
}
if ($type === 'Risk' || $type === 'Opportunity') {
    $where[] = "type=?";
    $params += [ $type ];
    $types .= "s";
}
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY score DESC, title ASC";

$stmt = $conn->prepare($sql);
if ($types !== "") {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$list = $stmt->get_result();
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

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Risk & Opportunity Registry</h3>
  <div>
    <a class="btn btn-primary" href="add_item.php">Add Entry</a>
  </div>
</div>

<form class="row g-2 mb-3" method="get" action="registry.php">
  <div class="col-auto">
    <input type="text" class="form-control" name="q" placeholder="Search title/owner/status" value="<?= htmlspecialchars($search) ?>">
  </div>
  <div class="col-auto">
    <select class="form-select" name="type">
      <option value="">All Types</option>
      <option <?= $type==='Risk' ? 'selected' : '' ?>>Risk</option>
      <option <?= $type==='Opportunity' ? 'selected' : '' ?>>Opportunity</option>
    </select>
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-secondary">Filter</button>
    <a class="btn btn-outline-dark" href="registry.php">Reset</a>
  </div>
</form>

<div class="table-responsive shadow-sm">
<table class="table table-striped table-hover bg-white">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Type</th>
      <th>Title</th>
      <th>Owner</th>
      <th>Status</th>
      <th>Impact</th>
      <th>Likelihood</th>
      <th>Score</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; while($r = $list->fetch_assoc()): ?>
    <tr>
      <td><?= $i++; ?></td>
      <td><?= htmlspecialchars($r['type']) ?></td>
      <td><?= htmlspecialchars($r['title']) ?></td>
      <td><?= htmlspecialchars($r['owner']) ?></td>
      <td><span class="badge text-bg-secondary"><?= htmlspecialchars($r['status']) ?></span></td>
      <td><?= (int)$r['impact'] ?></td>
      <td><?= (int)$r['likelihood'] ?></td>
      <td><span class="badge text-bg-dark"><?= (int)$r['impact'] * (int)$r['likelihood'] ?></span></td>
      <td>
        <a class="btn btn-sm btn-outline-primary" href="edit_item.php?id=<?= $r['id'] ?>">Edit</a>
        <a class="btn btn-sm btn-outline-danger" href="delete_item.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete this entry?');">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

