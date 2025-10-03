<?php
include __DIR__ . '/admin.header.php';

// ----------------------------
// Function to count rows in a table
// ----------------------------
if (!function_exists('countTable')) {
    function countTable($table, $conn) {
        $sql = "SELECT COUNT(*) AS total FROM `$table`";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            return $row['total'];
        }
        return 0;
    }
}

// ----------------------------
// KPI Counts
// ----------------------------
$totalUsers        = countTable('users', $conn);
$totalDoctors      = countTable('doctors', $conn);
$totalPatients     = countTable('patients', $conn);
$totalAppointments = countTable('appointments', $conn);
$totalCities       = countTable('cities', $conn);
$totalDiseases     = countTable('diseases', $conn);
$totalNews         = countTable('medical_news', $conn); // Fixed table name

// ----------------------------
// Recent Doctors
// ----------------------------
$recentDoctors = [];
$docQuery = "SELECT doctor_id, doctor_name, specialization 
             FROM doctors 
             ORDER BY doctor_id DESC 
             LIMIT 5";
$docResult = mysqli_query($conn, $docQuery);
if ($docResult && mysqli_num_rows($docResult) > 0) {
    while ($row = mysqli_fetch_assoc($docResult)) {
        $recentDoctors[] = $row;
    }
}

// ----------------------------
// Recent Patients
// ----------------------------
$recentPatients = [];
$patQuery = "SELECT patient_id, patient_name 
             FROM patients 
             ORDER BY patient_id DESC 
             LIMIT 5";
$patResult = mysqli_query($conn, $patQuery);
if ($patResult && mysqli_num_rows($patResult) > 0) {
    while ($row = mysqli_fetch_assoc($patResult)) {
        $recentPatients[] = $row;
    }
}

// ----------------------------
// Upcoming Appointments
// ----------------------------
$upcomingAppointments = [];
$appQuery = "SELECT a.appointment_id, a.appointment_date, a.appointment_time, a.status,
                    d.doctor_name, p.patient_name
             FROM appointments a
             JOIN doctors d ON a.doctor_id = d.doctor_id
             JOIN patients p ON a.patient_id = p.patient_id
             WHERE a.appointment_date >= CURDATE()
             ORDER BY a.appointment_date ASC, a.appointment_time ASC
             LIMIT 5";
$appResult = mysqli_query($conn, $appQuery);
if ($appResult && mysqli_num_rows($appResult) > 0) {
    while ($row = mysqli_fetch_assoc($appResult)) {
        $upcomingAppointments[] = $row;
    }
}
?>

<!-- KPI Cards -->
<div class="grid grid-4">
    <div class="card kpi"><div class="label">Total Users</div><div class="value"><?= $totalUsers ?></div></div>
    <div class="card kpi"><div class="label">Total Doctors</div><div class="value"><?= $totalDoctors ?></div></div>
    <div class="card kpi"><div class="label">Total Patients</div><div class="value"><?= $totalPatients ?></div></div>
    <div class="card kpi"><div class="label">Appointments</div><div class="value"><?= $totalAppointments ?></div></div>
    <div class="card kpi"><div class="label">Cities</div><div class="value"><?= $totalCities ?></div></div>
    <div class="card kpi"><div class="label">Diseases</div><div class="value"><?= $totalDiseases ?></div></div>
    <div class="card kpi"><div class="label">News Articles</div><div class="value"><?= $totalNews ?></div></div>
</div>

<!-- Quick Action Buttons -->
<div class="grid grid-4 mt-3">
    <a href="doctors.php" class="btn btn-dashboard">Manage Doctors</a>
    <a href="patients.php" class="btn btn-dashboard">Manage Patients</a>
    <a href="cities.php" class="btn btn-dashboard">Manage Cities</a>
    <a href="diseases.php" class="btn btn-dashboard">Manage Diseases</a>
    <a href="news.php" class="btn btn-dashboard">Manage News</a>
    <a href="appointments.php" class="btn btn-dashboard">View Appointments</a>
</div>

<!-- Upcoming Appointments -->
<div class="card mt-4">
    <h2>Upcoming Appointments</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Doctor</th>
                <th>Patient</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($upcomingAppointments)) {
                foreach ($upcomingAppointments as $row) {
                    echo "<tr>
                            <td>".htmlspecialchars($row['appointment_id'])."</td>
                            <td>".htmlspecialchars($row['doctor_name'])."</td>
                            <td>".htmlspecialchars($row['patient_name'])."</td>
                            <td>".htmlspecialchars($row['appointment_date'])."</td>
                            <td>".htmlspecialchars($row['appointment_time'])."</td>
                            <td>".htmlspecialchars($row['status'])."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No upcoming appointments</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Recent Doctors -->
<div class="card mt-4">
    <h2>Recent Doctors</h2>
    <ul>
        <?php
        if (!empty($recentDoctors)) {
            foreach ($recentDoctors as $doc) {
                echo "<li>".htmlspecialchars($doc['doctor_name'])." (".htmlspecialchars($doc['specialization']).")</li>";
            }
        } else {
            echo "<li>No doctors found</li>";
        }
        ?>
    </ul>
</div>

<!-- Recent Patients -->
<div class="card mt-4">
    <h2>Recent Patients</h2>
    <ul>
        <?php
        if (!empty($recentPatients)) {
            foreach ($recentPatients as $pat) {
                echo "<li>".htmlspecialchars($pat['patient_name'])."</li>";
            }
        } else {
            echo "<li>No patients found</li>";
        }
        ?>
    </ul>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
