<?php
require_once "config.php";
include "includes/header.php";
include "includes/sidebar.php";

/* ================= KPI DATA ================= */

// Total Students
$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM student");
$total_students = mysqli_fetch_assoc($q)['total'] ?? 0;

// Total Expenses
$q = mysqli_query($conn, "SELECT SUM(amount) AS total FROM expenses");
$total_expenses = mysqli_fetch_assoc($q)['total'] ?? 0;

// Total Rooms
$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM room");
$total_rooms = mysqli_fetch_assoc($q)['total'] ?? 0;

// Occupied Rooms
$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM room WHERE status='Occupied'");
$occupied_rooms = mysqli_fetch_assoc($q)['total'] ?? 0;

$available_rooms = max($total_rooms - $occupied_rooms, 0);

// Dummy Chart Data (can be replaced later)
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
$expense_data = [12000, 15000, 9000, 18000, 11000, 20000];
?>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h1 class="page-title">Operational Overview</h1>
            <p class="text-dim mb-0">
                Welcome back, <b><?= htmlspecialchars($_SESSION['admin']); ?></b>
            </p>
        </div>
        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded">
            <i class="fa-solid fa-calendar-day me-2"></i>
            <?= date("d M, Y"); ?>
        </span>
    </div>

    <!-- KPI ROW -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-icon"><i class="fa-solid fa-user-group"></i></div>
                <div class="kpi-info">
                    <p>Total Residents</p>
                    <h3><?= $total_students ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-icon" style="color:#10b981;background:rgba(16,185,129,0.1);">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div class="kpi-info">
                    <p>Total Expenses</p>
                    <h3>₹<?= number_format($total_expenses) ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-icon" style="color:#f59e0b;background:rgba(245,158,11,0.1);">
                    <i class="fa-solid fa-door-closed"></i>
                </div>
                <div class="kpi-info">
                    <p>Total Rooms</p>
                    <h3><?= $total_rooms ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-icon" style="color:#8b5cf6;background:rgba(139,92,246,0.1);">
                    <i class="fa-solid fa-percent"></i>
                </div>
                <div class="kpi-info">
                    <p>Occupancy</p>
                    <h3><?= ($total_rooms > 0) ? round(($occupied_rooms / $total_rooms) * 100) : 0 ?>%</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- CHARTS -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="chart-card">
                <h4><i class="fa-solid fa-chart-line text-primary"></i> Expense Analytics</h4>
                <canvas id="expenseChart" height="250"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="chart-card">
                <h4><i class="fa-solid fa-chart-pie text-warning"></i> Room Status</h4>
                <canvas id="occupancyChart"></canvas>
            </div>
        </div>
    </div>

</div>

<script>
const expenseChart = new Chart(
    document.getElementById('expenseChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($months) ?>,
            datasets: [{
                data: <?= json_encode($expense_data) ?>,
                backgroundColor: '#3b82f6',
                borderRadius: 10,
                barThickness: 25
            }]
        },
        options: { plugins: { legend: { display: false } } }
    }
);

const occupancyChart = new Chart(
    document.getElementById('occupancyChart'), {
        type: 'doughnut',
        data: {
            labels: ['Occupied', 'Available'],
            datasets: [{
                data: [<?= $occupied_rooms ?>, <?= $available_rooms ?>],
                backgroundColor: ['#3b82f6', '#1e293b'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '75%',
            plugins: { legend: { position: 'bottom' } }
        }
    }
);
</script>

<?php include "includes/footer.php"; ?>
