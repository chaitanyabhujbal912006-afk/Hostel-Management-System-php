<?php
require_once "config.php";
include "includes/header.php";
include "includes/sidebar.php";

// ================= ADD ROOM =================
if (isset($_POST['submit'])) {

    $room_no = trim($_POST['room_no']);
    $type    = trim($_POST['type']);
    $status  = trim($_POST['status']);

    if ($room_no && $type && $status) {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO room (room_no, type, status) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sss", $room_no, $type, $status);
        mysqli_stmt_execute($stmt);

        $success = "Room added successfully!";
    } else {
        $error = "Please fill all fields.";
    }
}
?>

<div class="main-content">

    <div class="mb-4">
        <h1 class="page-title">Add Room</h1>
        <p class="text-dim">Create a new hostel room</p>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="card bg-dark border border-secondary rounded-4 p-4">

        <form method="POST">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Room Number</label>
                    <input type="text" name="room_no" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Room Type</label>
                    <select name="type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="Single">Single</option>
                        <option value="Double">Double</option>
                        <option value="Triple">Triple</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Available">Available</option>
                        <option value="Occupied">Occupied</option>
                    </select>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" name="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-square-plus me-2"></i> Add Room
                </button>
            </div>
        </form>

    </div>

</div>

<?php include "includes/footer.php"; ?>
