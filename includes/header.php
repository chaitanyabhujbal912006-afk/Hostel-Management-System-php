<?php
// Common Header for all pages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hostel Pro</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- GLOBAL THEME -->
    <style>
        :root {
            --bg-body: #020617;
            --accent: #3b82f6;
            --accent-glow: rgba(59,130,246,0.4);
            --card-glass: rgba(15,23,42,0.7);
            --border-glass: rgba(255,255,255,0.08);
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
            --sidebar-width: 280px;
        }

        body {
            background: radial-gradient(circle at top right, #1e293b, #020617);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            margin: 0;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: rgba(15,23,42,0.85);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--border-glass);
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 3rem;
        }

        .sidebar-brand i {
            color: var(--accent);
            filter: drop-shadow(0 0 8px var(--accent-glow));
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-dim);
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 15px;
            border-radius: 12px;
            transition: 0.3s;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 8px;
        }

        .nav-link:hover {
            color: var(--text-main);
            background: rgba(255,255,255,0.05);
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(59,130,246,0.25), rgba(59,130,246,0.05));
            color: var(--accent);
            border: 1px solid rgba(59,130,246,0.3);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 3rem 4rem;
            width: calc(100% - var(--sidebar-width));
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
