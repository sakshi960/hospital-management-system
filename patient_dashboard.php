<?php
session_start();
include 'header.php';

$patient_id = $_SESSION['patient_id'];
?>

<h3 class="mb-4">Patient Dashboard</h3>

<div class="card p-4 bg-white shadow-sm mb-4">
    <h5>Your Appointments</h5>

    <table class="table table-hover mt-3">
        <thead>
            <tr>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $res = $conn->query("
                SELECT 
                    appointments.date,
                    doctors.name AS doctor_name,
                    doctors.specialization
                FROM appointments
                JOIN doctors ON appointments.doctor_id = doctors.id
                WHERE appointments.patient_id = '$patient_id'
                ORDER BY appointments.date DESC
            ");

            if($res->num_rows > 0){
                while($row = $res->fetch_assoc()){
                    echo "<tr>
                        <td>Dr. {$row['doctor_name']}</td>
                        <td>{$row['specialization']}</td>
                        <td>{$row['date']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No Appointments Found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<a href="book_appointment.php" class="btn btn-primary">
    Book New Appointment
</a>

<?php include 'footer.php'; ?>