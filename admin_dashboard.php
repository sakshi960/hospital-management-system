<?php include 'header.php'; ?>

<?php
$totalPatients = $conn->query("SELECT COUNT(*) as total FROM patients")->fetch_assoc()['total'];
$totalDoctors = $conn->query("SELECT COUNT(*) as total FROM doctors")->fetch_assoc()['total'];
$totalAppointments = $conn->query("SELECT COUNT(*) as total FROM appointments")->fetch_assoc()['total'];
$todayAppointments = $conn->query("
    SELECT COUNT(*) as total 
    FROM appointments 
    WHERE date = CURDATE()
")->fetch_assoc()['total'];
?>

<h3 class="mb-4">Admin Dashboard</h3>

<!-- Stats Cards -->
<div class="row g-4 mb-5">

    <div class="col-md-3">
        <div class="card-modern gradient-card shadow-sm">
            <h6>Total Patients</h6>
            <h2><?= $totalPatients ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern gradient-card shadow-sm">
            <h6>Total Doctors</h6>
            <h2><?= $totalDoctors ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern gradient-card shadow-sm">
            <h6>Total Appointments</h6>
            <h2><?= $totalAppointments ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern gradient-card shadow-sm">
            <h6>Today's Appointments</h6>
            <h2><?= $todayAppointments ?></h2>
        </div>
    </div>

</div>

<!-- Quick Actions -->
<h5 class="mb-3">Quick Actions</h5>

<div class="row g-3 mb-5">

    <div class="col-md-3">
        <a href="add_patient.php" class="btn btn-primary w-100 p-3">
            Add Patient
        </a>
    </div>

    <div class="col-md-3">
        <a href="add_doctor.php" class="btn btn-primary w-100 p-3">
            Add Doctor
        </a>
    </div>

    <div class="col-md-3">
        <a href="book_appointment.php" class="btn btn-primary w-100 p-3">
            Book Appointment
        </a>
    </div>

    <div class="col-md-3">
        <a href="view_appointments.php" class="btn btn-primary w-100 p-3">
            View All Appointments
        </a>
    </div>

</div>

<!-- Recent Appointments -->
<h5 class="mb-3">Recent Appointments</h5>

<div class="card p-4 bg-white shadow-sm">

<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Specialization</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $recent = $conn->query("
            SELECT 
                appointments.date,
                patients.name AS patient_name,
                doctors.name AS doctor_name,
                doctors.specialization
            FROM appointments
            JOIN patients ON appointments.patient_id = patients.id
            JOIN doctors ON appointments.doctor_id = doctors.id
            ORDER BY appointments.id DESC
            LIMIT 5
        ");

        if($recent->num_rows > 0){
            while($r = $recent->fetch_assoc()){
                echo "<tr>
                    <td>{$r['patient_name']}</td>
                    <td>Dr. {$r['doctor_name']}</td>
                    <td>{$r['specialization']}</td>
                    <td>{$r['date']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No Appointments Found</td></tr>";
        }
        ?>
    </tbody>
</table>

</div>

<?php include 'footer.php'; ?>