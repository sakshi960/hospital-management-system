<?php
session_start();
include 'header.php';

$patient_id = $_SESSION['patient_id'];
?>

<h3 class="mb-4">My Medical History</h3>

<div class="card p-4 bg-white shadow-sm">

<table class="table table-hover">
    <thead>
        <tr>
            <th>Doctor</th>
            <th>Diagnosis</th>
            <th>Prescription</th>
            <th>Notes</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $records = $conn->query("
            SELECT 
                medical_records.*,
                doctors.name AS doctor_name
            FROM medical_records
            JOIN doctors ON medical_records.doctor_id = doctors.id
            WHERE medical_records.patient_id = '$patient_id'
            ORDER BY medical_records.created_at DESC
        ");

        if($records->num_rows > 0){
            while($r = $records->fetch_assoc()){
                echo "<tr>
                    <td>Dr. {$r['doctor_name']}</td>
                    <td>{$r['diagnosis']}</td>
                    <td>{$r['prescription']}</td>
                    <td>{$r['notes']}</td>
                    <td>{$r['created_at']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No Medical Records Found</td></tr>";
        }
        ?>
    </tbody>
</table>

</div>

<?php include 'footer.php'; ?>