<?php
include 'check.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_alumni'])) {
        $name = $query->validate($_POST['name']);
        $job = $query->validate($_POST['job']);
        
        // Handle photo upload
        $photo = $_FILES['photo']['name'];
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $photo_extension = pathinfo($photo, PATHINFO_EXTENSION);
        
        if (!in_array(strtolower($photo_extension), $allowed_extensions)) {
            header('Location: alumni.php?error=invalid_photo');
            exit();
        }
        
        $new_photo_name = uniqid() . '-' . basename($photo);
        $target_path = "../assets/img/alumni/$new_photo_name";
        
        if (!is_dir('../assets/img/alumni')) {
            mkdir('../assets/img/alumni', 0777, true);
        }
        
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target_path)) {
            header('Location: alumni.php?error=upload_failed');
            exit();
        }
        
        $sql = "INSERT INTO alumni (photo, name, job) VALUES (?, ?, ?)";
        $query->eQuery($sql, [$new_photo_name, $name, $job]);
        
        header('Location: alumni.php?added=true');
        exit();
    }
    
    if (isset($_POST['update_alumni'])) {
        $id = $_POST['id'];
        $name = $query->validate($_POST['name']);
        $job = $query->validate($_POST['job']);
        
        // Get old photo for deletion if new photo uploaded
        $sql = "SELECT photo FROM alumni WHERE id=?";
        $result = $query->eQuery($sql, [$id]);
        $old_photo = $result[0]['photo'];
        
        // Check if new photo uploaded
        if (!empty($_FILES['photo']['name'])) {
            $photo = $_FILES['photo']['name'];
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            $photo_extension = pathinfo($photo, PATHINFO_EXTENSION);
            
            if (!in_array(strtolower($photo_extension), $allowed_extensions)) {
                header('Location: alumni.php?error=invalid_photo');
                exit();
            }
            
            // Delete old photo
            if (file_exists("../assets/img/alumni/$old_photo") && $old_photo !== 'default.jpg') {
                unlink("../assets/img/alumni/$old_photo");
            }
            
            $new_photo_name = uniqid() . '-' . basename($photo);
            $target_path = "../assets/img/alumni/$new_photo_name";
            
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target_path)) {
                header('Location: alumni.php?error=upload_failed');
                exit();
            }
            
            $sql = "UPDATE alumni SET photo=?, name=?, job=? WHERE id=?";
            $query->eQuery($sql, [$new_photo_name, $name, $job, $id]);
        } else {
            $sql = "UPDATE alumni SET name=?, job=? WHERE id=?";
            $query->eQuery($sql, [$name, $job, $id]);
        }
        
        header('Location: alumni.php?updated=true');
        exit();
    }
    
    if (isset($_POST['delete_alumni'])) {
        $id = $_POST['id'];
        
        // Get photo for deletion
        $sql = "SELECT photo FROM alumni WHERE id=?";
        $result = $query->eQuery($sql, [$id]);
        $photo = $result[0]['photo'];
        
        // Delete photo file
        if (file_exists("../assets/img/alumni/$photo") && $photo !== 'default.jpg') {
            unlink("../assets/img/alumni/$photo");
        }
        
        $sql = "DELETE FROM alumni WHERE id=?";
        $query->eQuery($sql, [$id]);
        
        header('Location: alumni.php?deleted=true');
        exit();
    }
}

$alumni = $query->select('alumni', '*', 'ORDER BY id DESC');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Alumni Management</title>
    <link href="../favicon.ico" rel="icon">
    <?php include 'includes/css.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php' ?>
        <div class="content-wrapper">

            <section class="content">
                <div class="container-fluid">

                    <?php if (isset($_GET['added'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Alumni added successfully!
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['updated'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Alumni updated successfully!
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['deleted'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Alumni deleted successfully!
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addAlumniModal">
                                        <i class="fas fa-plus"></i> Add Alumni
                                    </button>
                                </div>
                                <div class="card-body">
                                    <table id="alumniTable" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Photo</th>
                                                <th>Name</th>
                                                <th>Job</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; foreach ($alumni as $person): ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><img src="../assets/img/alumni/<?= htmlspecialchars($person['photo']) ?>" alt="<?= htmlspecialchars($person['name']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;"></td>
                                                    <td><?= htmlspecialchars($person['name']) ?></td>
                                                    <td><?= htmlspecialchars($person['job']) ?></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-warning edit-btn" 
                                                            data-id="<?= $person['id'] ?>"
                                                            data-photo="<?= htmlspecialchars($person['photo']) ?>"
                                                            data-name="<?= htmlspecialchars($person['name']) ?>"
                                                            data-job="<?= htmlspecialchars($person['job']) ?>">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                        <button class="btn btn-sm btn-danger delete-btn"
                                                            data-id="<?= $person['id'] ?>"
                                                            data-name="<?= htmlspecialchars($person['name']) ?>">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
        </div>

        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- Add Alumni Modal -->
    <div class="modal fade" id="addAlumniModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Alumni</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="photo">Photo</label>
                            <input type="file" class="form-control" name="photo" accept="image/*" required>
                            <small class="form-text text-muted">Accepted formats: JPG, JPEG, PNG, GIF</small>
                        </div>
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" name="name" required maxlength="255">
                        </div>
                        <div class="form-group">
                            <label for="job">Job/Position</label>
                            <input type="text" class="form-control" name="job" required maxlength="255">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="add_alumni" class="btn btn-primary">Add Alumni</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Alumni Modal -->
    <div class="modal fade" id="editAlumniModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Alumni</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" id="editForm" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Current Photo</label>
                            <div>
                                <img id="current_photo" src="" alt="Current Photo" style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="edit_photo">New Photo (optional)</label>
                            <input type="file" class="form-control" name="photo" id="edit_photo" accept="image/*">
                            <small class="form-text text-muted">Leave empty to keep current photo. Accepted formats: JPG, JPEG, PNG, GIF</small>
                        </div>
                        <div class="form-group">
                            <label for="edit_name">Name</label>
                            <input type="text" class="form-control" name="name" id="edit_name" required maxlength="255">
                        </div>
                        <div class="form-group">
                            <label for="edit_job">Job/Position</label>
                            <input type="text" class="form-control" name="job" id="edit_job" required maxlength="255">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="update_alumni" class="btn btn-primary">Update Alumni</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Alumni Modal -->
    <div class="modal fade" id="deleteAlumniModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Alumni</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST">
                    <input type="hidden" name="id" id="delete_id">
                    <div class="modal-body">
                        <p>Are you sure you want to delete <strong id="delete_name"></strong>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete_alumni" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'includes/js.php'; ?>
    
    <script>
        $(document).ready(function() {
            $('#alumniTable').DataTable();
            
            $('.edit-btn').click(function() {
                $('#edit_id').val($(this).data('id'));
                $('#edit_name').val($(this).data('name'));
                $('#edit_job').val($(this).data('job'));
                $('#current_photo').attr('src', '../assets/img/alumni/' + $(this).data('photo'));
                $('#editAlumniModal').modal('show');
            });
            
            $('.delete-btn').click(function() {
                $('#delete_id').val($(this).data('id'));
                $('#delete_name').text($(this).data('name'));
                $('#deleteAlumniModal').modal('show');
            });
        });
    </script>
</body>

</html>
