<?php
session_start();
include 'header.php';

$doctor_id = $_SESSION['doctor_id'];
?>

<h3 class="mb-4">Doctor Dashboard</h3>

<div class="card p-4 bg-white shadow-sm">
    <h5>Your Appointments</h5>

    <table class="table table-hover mt-3">
        <thead>
            <tr>
                <th>Patient Name</th>
                <th>Age</th>
                <th>Disease</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $res = $conn->query("
                SELECT 
                    appointments.date,
                    patients.name AS patient_name,
                    patients.age,
                    patients.disease
                FROM appointments
                JOIN patients ON appointments.patient_id = patients.id
                WHERE appointments.doctor_id = '$doctor_id'
                ORDER BY appointments.date DESC
            ");

            if($res->num_rows > 0){
                while($row = $res->fetch_assoc()){
                    echo "<tr>
                        <td>{$row['patient_name']}</td>
                        <td>{$row['age']}</td>
                        <td>{$row['disease']}</td>
                        <td>{$row['date']}</td>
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