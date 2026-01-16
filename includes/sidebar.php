<?php
$current = basename($_SERVER['PHP_SELF']);
$base = "/hostel_python"; // 🔥 CHANGE ONLY if folder name is different
?>

<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fa-solid fa-bolt-lightning"></i>
        <span>HOSTEL PRO</span>
    </div>

    <ul class="nav-menu" style="list-style:none; padding:0;">

        <li>
            <a href="<?= $base ?>/dashboard.php" class="nav-link <?= ($current=='dashboard.php')?'active':'' ?>">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>
        </li>

        <li>
            <a href="<?= $base ?>/student_list.php" class="nav-link <?= ($current=='student_list.php')?'active':'' ?>">
                <i class="fa-solid fa-users"></i> Students
            </a>
        </li>

        <li>
            <a href="<?= $base ?>/add_student.php" class="nav-link <?= ($current=='add_student.php')?'active':'' ?>">
                <i class="fa-solid fa-user-plus"></i> Add Student
            </a>
        </li>

        <li>
            <a href="<?= $base ?>/flat_list.php" class="nav-link <?= ($current=='flat_list.php')?'active':'' ?>">
                <i class="fa-solid fa-door-open"></i> Rooms
            </a>
        </li>

        <li>
            <a href="<?= $base ?>/add_flat.php" class="nav-link <?= ($current=='add_flat.php')?'active':'' ?>">
                <i class="fa-solid fa-square-plus"></i> Add Room
            </a>
        </li>

        <li>
            <a href="<?= $base ?>/expenses_list.php" class="nav-link <?= ($current=='expenses_list.php')?'active':'' ?>">
                <i class="fa-solid fa-wallet"></i> Expenses
            </a>
        </li>

        <li>
            <a href="<?= $base ?>/allocation.php" class="nav-link <?= ($current=='allocation.php')?'active':'' ?>">
                <i class="fa-solid fa-key"></i> Allocate Room
            </a>
        </li>

        <li>
            <a href="<?= $base ?>/rent_collection.php" class="nav-link <?= ($current=='rent_collection.php')?'active':'' ?>">
                <i class="fa-solid fa-money-bill-wave"></i> Rent Records
            </a>
        </li>
    </ul>

    <a href="<?= $base ?>/logout.php" class="nav-link" style="color:#ef4444; margin-top:auto;">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
</div>
