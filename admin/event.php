<?php
include 'check.php';

// Fetch events
$events = $query->select('events', '*', 'ORDER BY posted_date DESC');

// Event deletion process
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];

    // Get image URL
    $event = $query->select('events', '*', "WHERE id = $delete_id");
    if (!empty($event) && !empty($event[0]['image_url'])) {
        $imageUrl = "../assets/img/events/" . $event[0]['image_url'];
        if (file_exists($imageUrl)) {
            unlink($imageUrl);
        }
    }

    // Delete the event
    $query->eQuery('DELETE FROM events WHERE id = ?', [$delete_id]);
    exit('success');
}

// Event addition process
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $posted_date = $_POST['posted_date'];

    // Image upload process
    $uploaded_image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = basename($_FILES['image']['name']);
        $encrypted_name = md5(time() . $image_name) . "." . pathinfo($image_name, PATHINFO_EXTENSION);
        $target_dir = "../assets/img/events/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $target_file = $target_dir . $encrypted_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $uploaded_image = $encrypted_name;
        }
    }

    $query->eQuery('INSERT INTO events (title, content, image_url, posted_date) VALUES (?, ?, ?, ?)', 
                   [$title, $content, $uploaded_image, $posted_date]);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Event update process
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update' && isset($_POST['update_id'])) {
    $update_id = $_POST['update_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $posted_date = $_POST['posted_date'];

    // Get current event data
    $current_event = $query->select('events', '*', "WHERE id = $update_id");
    $current_image = $current_event[0]['image_url'];

    // Image upload process
    $uploaded_image = $current_image; // Default: keep current image
    
    // Check if a new file was uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK && $_FILES['image']['size'] > 0) {
        $image_name = basename($_FILES['image']['name']);
        $encrypted_name = md5(time() . $image_name . rand(1000, 9999)) . "." . pathinfo($image_name, PATHINFO_EXTENSION);
        $target_dir = "../assets/img/events/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $target_file = $target_dir . $encrypted_name;

        // Try to upload the new file
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            // Delete old image only after successful upload
            if (!empty($current_image)) {
                $old_image_path = "../assets/img/events/" . $current_image;
                if (file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
            }
            $uploaded_image = $encrypted_name;
        }
    }

    $query->eQuery('UPDATE events SET title = ?, content = ?, image_url = ?, posted_date = ? WHERE id = ?', 
                   [$title, $content, $uploaded_image, $posted_date, $update_id]);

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
    <title>Events Management</title>
    <link href="../favicon.ico" rel="icon">
    <?php include 'includes/css.php'; ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php' ?>
        <div class="content-wrapper">

            <section class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-md-12">

                            <!-- Add Event Button -->
                            <button type="button" class="btn btn-primary mb-3" data-toggle="modal"
                                data-target="#addEventModal">
                                Add Event
                            </button>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>Posted Date</th>
                                        <th>Content Preview</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="eventTable">
                                    <?php foreach ($events as $i => $event): ?>
                                        <tr id="event<?php echo $event['id']; ?>">
                                            <td><?php echo $i + 1; ?></td>
                                            <td><?php echo htmlspecialchars($event['title']); ?></td>
                                            <td>
                                                <?php if (!empty($event['image_url'])): ?>
                                                    <img src="../assets/img/events/<?= $event['image_url'] ?>"
                                                        alt="<?php echo htmlspecialchars($event['title']); ?>"
                                                        style="width: 100px;">
                                                <?php else: ?>
                                                    <span class="text-muted">No Image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('d M Y, H:i', strtotime($event['posted_date'])); ?></td>
                                            <td><?php echo htmlspecialchars(substr($event['content'], 0, 100)) . '...'; ?></td>
                                            <td>
                                                <button type="button" class="btn btn-warning btn-sm" 
                                                        data-toggle="modal" 
                                                        data-target="#editEventModal<?php echo $event['id']; ?>">
                                                    Edit
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="deleteEvent(<?php echo $event['id']; ?>)">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Edit Event Modal -->
                                        <div class="modal fade" id="editEventModal<?php echo $event['id']; ?>" tabindex="-1" role="dialog">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Event</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form method="POST" enctype="multipart/form-data">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="action" value="update">
                                                            <input type="hidden" name="update_id" value="<?php echo $event['id']; ?>">
                                                            
                                                            <div class="form-group">
                                                                <label for="title">Event Title</label>
                                                                <input type="text" class="form-control" name="title"
                                                                    value="<?php echo htmlspecialchars($event['title']); ?>" 
                                                                    maxlength="255" required>
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="posted_date">Posted Date</label>
                                                                <input type="datetime-local" class="form-control" name="posted_date"
                                                                    value="<?php echo date('Y-m-d\TH:i', strtotime($event['posted_date'])); ?>" 
                                                                    required>
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="content">Content</label>
                                                                <textarea class="form-control" name="content" rows="6" required><?php echo htmlspecialchars($event['content']); ?></textarea>
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="image">Event Image</label>
                                                                <?php if (!empty($event['image_url'])): ?>
                                                                    <div class="mb-2">
                                                                        <img src="../assets/img/events/<?= $event['image_url'] ?>" 
                                                                             style="max-width: 200px;" 
                                                                             alt="Current Image">
                                                                        <p class="text-muted">Current image</p>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <input type="file" class="form-control" name="image" accept="image/*">
                                                                <small class="form-text text-muted">Leave empty to keep current image</small>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Update Event</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- Add Event Modal -->
                            <div class="modal fade" id="addEventModal" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add New Event</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <input type="hidden" name="action" value="add">
                                                
                                                <div class="form-group">
                                                    <label for="title">Event Title</label>
                                                    <input type="text" class="form-control" name="title"
                                                        placeholder="Enter event title" maxlength="255" required>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label for="posted_date">Posted Date</label>
                                                    <input type="datetime-local" class="form-control" name="posted_date"
                                                        value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label for="content">Content</label>
                                                    <textarea class="form-control" name="content" rows="6"
                                                        placeholder="Enter event content..." required></textarea>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label for="image">Event Image</label>
                                                    <input type="file" class="form-control" name="image" 
                                                        accept="image/*" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Add Event</button>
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
        function deleteEvent(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this event!",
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
                                $('#event' + id).remove();
                                Swal.fire("Deleted!", "Event deleted successfully!", "success");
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
