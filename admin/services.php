<?php
include 'check.php';

/* ===============================
   HANDLE UPDATE (INLINE — SAMA SEPERTI STATISTICS)
=============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id          = (int) $_POST['id'];
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);

    $sql = "UPDATE services 
            SET title = ?, description = ?
            WHERE id = ?";

    $params = [$title, $description, $id];
    $ok = $query->eQuery($sql, $params);

    header("Location: services.php?updated=" . ($ok ? "true" : "false"));
    exit;
}

/* ===============================
   FETCH DATA (SAMA SEPERTI STATISTICS)
=============================== */
$services = $query->select('services');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Services</title>
    <?php include 'includes/css.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

<?php include 'includes/header.php'; ?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">

<?php if (isset($_GET['updated'])): ?>
<div class="alert alert-<?= $_GET['updated'] === 'true' ? 'success' : 'danger'; ?> mt-3">
    <?= $_GET['updated'] === 'true' ? 'Update berhasil' : 'Update gagal'; ?>
</div>
<?php endif; ?>

<div class="row mt-3">
<div class="col-12">

<table class="table table-bordered">
<thead>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Description</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php foreach ($services as $service): ?>
<tr>
    <td><?= $service['id']; ?></td>
    <td><?= $service['title']; ?></td>
    <td><?= $service['description']; ?></td>
    <td>
        <button class="btn btn-warning"
                data-toggle="modal"
                data-target="#edit<?= $service['id']; ?>">
            Edit
        </button>
    </td>
</tr>

<!-- MODAL (SAMA POLA STATISTICS) -->
<div class="modal fade" id="edit<?= $service['id']; ?>">
<div class="modal-dialog">
<div class="modal-content">

<form method="POST">
<div class="modal-header">
    <h5 class="modal-title">Edit Service</h5>
    <button type="button" class="close" data-dismiss="modal">
        <span>&times;</span>
    </button>
</div>

<div class="modal-body">
    <input type="hidden" name="id" value="<?= $service['id']; ?>">

    <input class="form-control mb-2" name="title"
           value="<?= $service['title']; ?>" required>

    <textarea class="form-control"
              name="description"
              required><?= $service['description']; ?></textarea>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">
        Close
    </button>
    <button class="btn btn-primary" type="submit">
        Update
    </button>
</div>
</form>

</div>
</div>
</div>
<?php endforeach; ?>

</tbody>
</table>

</div>
</div>

</div>
</section>
</div>

<?php include 'includes/footer.php'; ?>
</div>

<?php include 'includes/js.php'; ?>
</body>
</html>
