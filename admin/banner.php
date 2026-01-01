<?php
include 'check.php';

/* ===============================
   HANDLE ADD BANNER (INLINE)
=============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {

    if (!empty($_FILES['image']['name'])) {

        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $newImageName = uniqid('banner_', true) . '.' . $extension;
        $target = "../assets/img/banners/" . $newImageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {

            $title        = trim($_POST['title']);
            $description  = trim($_POST['description']);
            $button_text  = trim($_POST['button_text']);
            $button_link  = trim($_POST['button_link']);

            $sql = "INSERT INTO banners 
                    (image, title, description, button_text, button_link)
                    VALUES (?, ?, ?, ?, ?)";

            $params = [
                $newImageName,
                $title,
                $description,
                $button_text,
                $button_link
            ];

            $query->eQuery($sql, $params);
            header("Location: banner.php");
            exit;
        }
    }
}

/* ===============================
   HANDLE DELETE (INLINE – SAMA POLA)
=============================== */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];
    $banner = $query->select('banners', '*', "WHERE id = $id");

    if (isset($banner[0])) {

        $imagePath = "../assets/img/banners/" . $banner[0]['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $query->executeQuery("DELETE FROM banners WHERE id = $id");
        header("Location: banner.php");
        exit;
    }
}

/* ===============================
   FETCH DATA
=============================== */
$banners = $query->select('banners');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Banner Management</title>
    <?php include 'includes/css.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

<?php include 'includes/header.php'; ?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">

<!-- ADD BUTTON -->
<button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addBanner">
    Add Banner
</button>

<!-- ADD MODAL -->
<div class="modal fade" id="addBanner">
<div class="modal-dialog">
<div class="modal-content">

<form method="POST" enctype="multipart/form-data">
<div class="modal-header">
    <h5>Add Banner</h5>
</div>

<div class="modal-body">
    <input type="file" name="image" class="form-control mb-2" required>
    <input type="text" name="title" class="form-control mb-2" placeholder="Title" required>
    <textarea name="description" class="form-control mb-2" placeholder="Description" required></textarea>
    <input type="text" name="button_text" class="form-control mb-2" placeholder="Button Text" required>
    <input type="text" name="button_link" class="form-control mb-2" placeholder="Button Link" required>
</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
    <button class="btn btn-primary" type="submit" name="add">Add</button>
</div>
</form>

</div>
</div>
</div>

<!-- TABLE -->
<table class="table table-bordered mt-3">
<thead>
<tr>
    <th>No</th>
    <th>Image</th>
    <th>Title</th>
    <th>Description</th>
    <th>Button</th>
    <th>Link</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php foreach ($banners as $i => $banner): ?>
<tr>
    <td><?= $i + 1; ?></td>
    <td>
        <img src="../assets/img/banners/<?= $banner['image']; ?>" width="120">
    </td>
    <td><?= $banner['title']; ?></td>
    <td><?= $banner['description']; ?></td>
    <td><?= $banner['button_text']; ?></td>
    <td><?= $banner['button_link']; ?></td>
    <td>
        <a href="banner.php?delete=<?= $banner['id']; ?>"
           class="btn btn-danger"
           onclick="return confirm('Delete this banner?')">
           Delete
        </a>
    </td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

</div>
</section>
</div>

<?php include 'includes/footer.php'; ?>
</div>

<?php include 'includes/js.php'; ?>
</body>
</html>
