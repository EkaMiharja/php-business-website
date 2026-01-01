<?php
include 'check.php';

// Fetch vision and mission
$visionMissions = $query->select('vision_mission', '*', 'ORDER BY type, order_by');

// Vision and Mission deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $query->eQuery('DELETE FROM vision_mission WHERE id = ?', [$delete_id]);
    exit('success');
}

// Vision and Mission addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $type = $_POST['type'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $icon = $_POST['icon'];
    $order_by = $_POST['order_by'];

    $query->eQuery('INSERT INTO vision_mission (type, title, description, icon, order_by) VALUES (?, ?, ?, ?, ?)', 
                   [$type, $title, $description, $icon, $order_by]);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Vision and Mission update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update' && isset($_POST['update_id'])) {
    $update_id = $_POST['update_id'];
    $type = $_POST['type'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $icon = $_POST['icon'];
    $order_by = $_POST['order_by'];

    $query->eQuery('UPDATE vision_mission SET type = ?, title = ?, description = ?, icon = ?, order_by = ? WHERE id = ?', 
                   [$type, $title, $description, $icon, $order_by, $update_id]);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Vision & Mission Management</title>
    <link href="../favicon.ico" rel="icon">
    <?php include 'includes/css.php'; ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php' ?>
        <div class="content-wrapper">

            <section class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-md-12">

                            <!-- Add Button -->
                            <button type="button" class="btn btn-primary mb-3" data-toggle="modal"
                                data-target="#addModal">
                                <i class="fas fa-plus"></i> Add Vision/Mission
                            </button>

                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Type</th>
                                        <th>Title</th>
                                        <th>Icon</th>
                                        <th>Order</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="dataTable">
                                    <?php foreach ($visionMissions as $i => $item): ?>
                                        <tr id="item<?php echo $item['id']; ?>">
                                            <td><?php echo $i + 1; ?></td>
                                            <td>
                                                <span class="badge <?php echo $item['type'] === 'vision' ? 'badge-primary' : 'badge-success'; ?>">
                                                    <?php echo ucfirst($item['type']); ?>
                                                </span>
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($item['title']); ?></strong></td>
                                            <td><i class="<?php echo htmlspecialchars($item['icon']); ?>"></i> <?php echo htmlspecialchars($item['icon']); ?></td>
                                            <td><span class="badge badge-info"><?php echo $item['order_by']; ?></span></td>
                                            <td><?php echo htmlspecialchars(substr($item['description'], 0, 60)) . '...'; ?></td>
                                            <td>
                                                <button type="button" class="btn btn-warning btn-sm" 
                                                        data-toggle="modal" 
                                                        data-target="#editModal<?php echo $item['id']; ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="deleteItem(<?php echo $item['id']; ?>)">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal<?php echo $item['id']; ?>" tabindex="-1" role="dialog">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Vision/Mission</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form method="POST" enctype="multipart/form-data">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="action" value="update">
                                                            <input type="hidden" name="update_id" value="<?php echo $item['id']; ?>">
                                                            
                                                            <div class="form-group">
                                                                <label for="type">Type</label>
                                                                <select class="form-control" name="type" required>
                                                                    <option value="vision" <?php echo $item['type'] === 'vision' ? 'selected' : ''; ?>>Vision</option>
                                                                    <option value="mission" <?php echo $item['type'] === 'mission' ? 'selected' : ''; ?>>Mission</option>
                                                                </select>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="title">Title</label>
                                                                <input type="text" class="form-control" name="title"
                                                                    value="<?php echo htmlspecialchars($item['title']); ?>" 
                                                                    maxlength="255" required>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="icon">Icon (Font Awesome Class)</label>
                                                                <input type="text" class="form-control" name="icon" placeholder="e.g., fas fa-eye"
                                                                    value="<?php echo htmlspecialchars($item['icon']); ?>" 
                                                                    maxlength="255">
                                                                <small class="form-text text-muted">Use Font Awesome icon classes like: fas fa-eye, fas fa-lightbulb, etc.</small>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="order_by">Order</label>
                                                                <input type="number" class="form-control" name="order_by" min="1"
                                                                    value="<?php echo $item['order_by']; ?>" required>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="description">Description</label>
                                                                <textarea class="form-control" name="description" rows="5" required><?php echo htmlspecialchars($item['description']); ?></textarea>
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
                            <div class="modal fade" id="addModal" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add Vision/Mission</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <input type="hidden" name="action" value="add">
                                                
                                                <div class="form-group">
                                                    <label for="type">Type</label>
                                                    <select class="form-control" name="type" required>
                                                        <option value="">Select Type</option>
                                                        <option value="vision">Vision</option>
                                                        <option value="mission">Mission</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="title">Title</label>
                                                    <input type="text" class="form-control" name="title"
                                                        placeholder="Enter title" maxlength="255" required>
                                                </div>

                                                <div class="form-group">
                                                    <label for="icon">Icon (Font Awesome Class)</label>
                                                    <input type="text" class="form-control" name="icon" placeholder="e.g., fas fa-eye"
                                                        maxlength="255">
                                                    <small class="form-text text-muted">Use Font Awesome icon classes like: fas fa-eye, fas fa-lightbulb, etc.</small>
                                                </div>

                                                <div class="form-group">
                                                    <label for="order_by">Order</label>
                                                    <input type="number" class="form-control" name="order_by" min="1" value="1" required>
                                                </div>

                                                <div class="form-group">
                                                    <label for="description">Description</label>
                                                    <textarea class="form-control" name="description" rows="5" placeholder="Enter description..." required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Add</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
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
        function deleteItem(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this item!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        type: 'POST',
                        url: '',
                        data: {
                            action: 'delete',
                            delete_id: id
                        },
                        success: function (response) {
                            if (response === 'success') {
                                $('#item' + id).remove();
                                Swal.fire("Deleted!", "Item deleted successfully!", "success");
                            } else {
                                Swal.fire("Error!", "An error occurred!", "error");
                            }
                        },
                        error: function () {
                            Swal.fire("Error!", "An error occurred with the AJAX request!", "error");
                        }
                    });
                }
            });
        }
    </script>

</body>

</html>
