<?php
include 'check.php';

/* ===============================
   HANDLE UPDATE
=============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id          = (int) $_POST['id'];
    $icon        = trim($_POST['icon']);
    $count       = (int) $_POST['count'];
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);

    $sql = "UPDATE statistics 
            SET icon=?, `count`=?, title=?, description=? 
            WHERE id=?";

    $params = [$icon, $count, $title, $description, $id];
    $ok = $query->eQuery($sql, $params);

    header("Location: statistics.php?updated=" . ($ok ? "true" : "false"));
    exit;
}

/* ===============================
   FETCH DATA
=============================== */
$statistics = $query->select('statistics');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Statistics</title>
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
                                <th>Icon</th>
                                <th>Count</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>

                            <?php foreach ($statistics as $stat): ?>
                            <tr>
                                <td><?= $stat['id']; ?></td>
                                <td><?= $stat['icon']; ?></td>
                                <td><?= $stat['count']; ?></td>
                                <td><?= $stat['title']; ?></td>
                                <td><?= $stat['description']; ?></td>
                                <td>
                                    <button class="btn btn-warning" data-toggle="modal"
                                            data-target="#edit<?= $stat['id']; ?>">
                                        Edit
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="edit<?= $stat['id']; ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form method="POST">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Statistic</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $stat['id']; ?>">

                                                <input class="form-control mb-2" name="icon" value="<?= $stat['icon']; ?>" required>
                                                <input class="form-control mb-2" name="count" type="number" value="<?= $stat['count']; ?>" required>
                                                <input class="form-control mb-2" name="title" value="<?= $stat['title']; ?>" required>
                                                <textarea class="form-control" name="description" required><?= $stat['description']; ?></textarea>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button class="btn btn-primary" type="submit">Update</button>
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
