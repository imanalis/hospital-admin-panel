<?php
// Include database connection
require_once __DIR__ . '/../Includes/db.php';

// Get current page
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CARE Hospital Management - Admin Panel</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="../Assets/css/admin.css">
</head>
<body>
<div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar shadow-lg">
        <div class="brand d-flex justify-content-between align-items-center px-2">
            <span class="fw-bold fs-5 text-white"><i class="fa-solid fa-hospital"></i> CARE</span>
            <button class="btn btn-sm btn-outline-light toggle-btn" title="Collapse Sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <nav class="nav flex-column mt-4">
            <?php
            $links = array(
                "index.php" => array("Dashboard", "fa-gauge"),
                "users.php" => array("Users", "fa-users"),
                "doctors.php" => array("Doctors", "fa-user-md"),
                "patients.php" => array("Patients", "fa-bed-pulse"),
                "appointments.php" => array("Appointments", "fa-calendar-check"),
                "availability.php" => array("Doctor Availability", "fa-clock"),
                "diseases.php" => array("Diseases", "fa-virus"),
                "news.php" => array("Medical News", "fa-newspaper"),
                "cities.php" => array("Cities", "fa-city")
            );

            foreach ($links as $file => $data) {
                $active = ($current_page == $file) ? 'active bg-primary rounded' : '';
                echo '<a href="'.$file.'" class="nav-link text-white '.$active.'">';
                echo '<i class="fa-solid '.$data[1].'"></i> <span>'.$data[0].'</span>';
                echo '</a>';
            }
            ?>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="content">
        <!-- Topbar -->
        <div class="topbar d-flex justify-content-between align-items-center shadow-sm">
            <h1 class="page-title mb-0"><i class="fa-solid fa-gauge-high"></i> Admin Panel</h1>
            <div class="topbar-actions d-flex align-items-center gap-3">
                <a href="register.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-user-plus"></i> Register</a>
                <a href="logout.php" class="btn btn-danger btn-sm"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </div>
        </div>

        <div class="container-fluid py-3">
        <!-- Page content starts here -->
