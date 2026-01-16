<?php
require_once "config.php";
include "includes/header.php";
include "includes/sidebar.php";

// ================= FORM SUBMIT =================
if (isset($_POST['submit'])) {

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $phone  = trim($_POST['phone']);
    $room   = trim($_POST['room']);
    $rent   = trim($_POST['rent']);

    if ($name && $phone && $room && $rent) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO student (name, email, phone, room_no, rent) VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssssi", $name, $email, $phone, $room, $rent);
        mysqli_stmt_execute($stmt);

        $success = "Student added successfully!";
    } else {
        $error = "Please fill all required fields.";
    }
}
?>

<div class="main-content">

    <div class="mb-4">
        <h1 class="page-title">Add Student</h1>
        <p class="text-dim">Register a new hostel resident</p>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="card p-4 bg-dark border border-secondary rounded-4">
        <form method="POST">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Student Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Room No</label>
                    <input type="text" name="room" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Monthly Rent</label>
                    <input type="number" name="rent" class="form-control" required>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" name="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-user-plus me-2"></i> Add Student
                </button>
            </div>

        </form>
    </div>

</div>

<?php include "includes/footer.php"; ?>
