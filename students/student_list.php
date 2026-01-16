<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "config.php";
include "includes/header.php";
include "includes/sidebar.php";
?>

<?php
require_once "config.php";
include "includes/header.php";
include "includes/sidebar.php";

// ================= FETCH STUDENTS =================
$result = mysqli_query(
    $conn,
    "SELECT id, name, email, phone, room_no, rent FROM student ORDER BY id DESC"
);
?>

<div class="main-content">

    <div class="mb-4 d-flex justify-content-between align-items-end">
        <div>
            <h1 class="page-title">Students</h1>
            <p class="text-dim">List of all hostel residents</p>
        </div>
        <a href="add_student.php" class="btn btn-primary">
            <i class="fa-solid fa-user-plus me-2"></i> Add Student
        </a>
    </div>

    <div class="card bg-dark border border-secondary rounded-4 p-3">

        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr class="text-dim">
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Room</th>
                        <th>Rent (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td><?= htmlspecialchars($row['room_no']) ?></td>
                                <td><?= number_format($row['rent']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-dim py-4">
                                No students found
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>
