<?php
include 'check.php';

/* ===============================
    SAFETY LIMIT (ANTI HANG)
=============================== */
ini_set('max_execution_time', 60);
ini_set('memory_limit', '256M');

/* ===============================
   FETCH PRODUCTS
=============================== */
$sql = 'SELECT p.*, c.category_name,
        (SELECT image_url FROM product_images WHERE product_id = p.id LIMIT 1) as first_image
        FROM products p 
        LEFT JOIN category c ON p.category_id = c.id
        ORDER BY p.id DESC';

$result = $query->executeQuery($sql);
$products = $result->fetch_all(MYSQLI_ASSOC) ?: [];

$categories = $query->select('category');

/* ===============================
   DELETE PRODUCT (AJAX)
=============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {

    $delete_id = (int) $_POST['delete_id'];

    $images = $query->select('product_images', '*', "WHERE product_id = $delete_id");
    foreach ($images as $img) {
        $path = "../assets/img/product/" . $img['image_url'];
        if (file_exists($path)) unlink($path);
    }

    $query->eQuery('DELETE FROM product_images WHERE product_id = ?', [$delete_id]);
    $query->eQuery('DELETE FROM products WHERE id = ?', [$delete_id]);

    exit('success');
}

/* ===============================
   ADD PRODUCT (FIXED & FAST)
=============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {

    $product_name = trim($_POST['product_name']);
    $description  = trim($_POST['description']);
    $category_id  = (int) $_POST['category_id'];

    // Insert product first
    $query->eQuery(
        'INSERT INTO products (product_name, description, category_id) VALUES (?, ?, ?)',
        [$product_name, $description, $category_id]
    );

    $product_id = $query->lastInsertId();
    if (!$product_id) {
        die('Failed to insert product');
    }

    // Handle images (MAX 5, MAX 2MB)
    $maxFiles = min(count($_FILES['image']['name']), 5);

    for ($i = 0; $i < $maxFiles; $i++) {

        if ($_FILES['image']['error'][$i] !== 0) continue;
        if ($_FILES['image']['size'][$i] > 2 * 1024 * 1024) continue;

        $ext = pathinfo($_FILES['image']['name'][$i], PATHINFO_EXTENSION);
        $filename = uniqid('product_', true) . '.' . $ext;

        $target = "../assets/img/product/" . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'][$i], $target)) {
            $query->eQuery(
                'INSERT INTO product_images (product_id, image_url) VALUES (?, ?)',
                [$product_id, $filename]
            );
        }
    }

    header("Location: " . $_SERVER['PHP_SELF'] . '?status=ok');
    exit;
}

/* ===============================
   UPDATE PRODUCT
=============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {

    $update_id   = (int) $_POST['update_id'];
    $product_name = trim($_POST['product_name']);
    $description  = trim($_POST['description']);
    $category_id  = (int) $_POST['category_id'];

    $query->eQuery(
        'UPDATE products SET product_name=?, description=?, category_id=? WHERE id=?',
        [$product_name, $description, $category_id, $update_id]
    );

    // Replace images if uploaded
    if (!empty($_FILES['image']['name'][0])) {

        $oldImages = $query->select('product_images', '*', "WHERE product_id = $update_id");
        foreach ($oldImages as $img) {
            $path = "../assets/img/product/" . $img['image_url'];
            if (file_exists($path)) unlink($path);
        }
        $query->eQuery('DELETE FROM product_images WHERE product_id = ?', [$update_id]);

        $maxFiles = min(count($_FILES['image']['name']), 5);
        for ($i = 0; $i < $maxFiles; $i++) {

            if ($_FILES['image']['error'][$i] !== 0) continue;
            if ($_FILES['image']['size'][$i] > 2 * 1024 * 1024) continue;

            $ext = pathinfo($_FILES['image']['name'][$i], PATHINFO_EXTENSION);
            $filename = uniqid('product_', true) . '.' . $ext;

            if (move_uploaded_file($_FILES['image']['tmp_name'][$i], "../assets/img/product/" . $filename)) {
                $query->eQuery(
                    'INSERT INTO product_images (product_id, image_url) VALUES (?, ?)',
                    [$update_id, $filename]
                );
            }
        }
    }

    header("Location: " . $_SERVER['PHP_SELF'] . '?status=ok');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Structure</title>
    <?php include 'includes/css.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">
<?php include 'includes/header.php'; ?>

<div class="content-wrapper">
<section class="content">
<div class="container-fluid">

<?php if (isset($_GET['status'])): ?>
    <?php $ok = $_GET['status'] === 'ok'; ?>
    <div class="alert alert-<?= $ok ? 'success' : 'danger'; ?> alert-dismissible fade show mt-3" role="alert">
        <?= $ok ? 'Saved successfully.' : 'Save failed.'; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addProductModal">
    Add Product
</button>

<table class="table table-bordered">
<thead>
<tr>
    <th>No</th>
    <th>Name</th>
    <th>Image</th>
    <th>Description</th>
    <th>Category</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php foreach ($products as $i => $p): ?>
<tr id="product<?= $p['id']; ?>">
    <td><?= $i + 1; ?></td>
    <td><?= htmlspecialchars($p['product_name']); ?></td>
    <td>
        <img src="../assets/img/product/<?= $p['first_image'] ?? 'default.jpg'; ?>"
             width="100" onerror="this.src='../assets/img/product/default.jpg'">
    </td>
    <td><?= htmlspecialchars($p['description']); ?></td>
    <td><?= htmlspecialchars($p['category_name'] ?? 'N/A'); ?></td>
    <td>
        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal<?= $p['id']; ?>">Edit</button>
        <button class="btn btn-danger btn-sm" onclick="deleteProduct(<?= $p['id']; ?>)">Delete</button>
    </td>
</tr>

<!-- Edit Modal -->
<div class="modal fade" id="editModal<?= $p['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="update_id" value="<?= $p['id']; ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($p['product_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required><?= htmlspecialchars($p['description']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id']; ?>" <?= $p['category_id'] == $c['id'] ? 'selected' : ''; ?>><?= htmlspecialchars($c['category_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Replace Images (max 5, optional)</label>
                        <input type="file" name="image[]" class="form-control" multiple accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

</tbody>
</table>

<!-- Add Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="product_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id']; ?>"><?= htmlspecialchars($c['category_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Images (max 5, 2MB each)</label>
                        <input type="file" name="image[]" class="form-control" multiple accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

</div>
</section>
</div>

<?php include 'includes/footer.php'; ?>
</div>

<?php include 'includes/js.php'; ?>

<script>
function deleteProduct(id) {
    if (!confirm('Delete this product?')) return;

    $.post('', {action:'delete', delete_id:id}, function(res){
        if(res === 'success'){
            $('#product'+id).remove();
        }
    });
}
</script>

</body>
</html>
