<?php include 'header.php'; ?>

<h3 class="mb-4">Medical Records</h3>

<div class="card p-4 bg-white shadow-sm">

<table class="table table-hover">
    <thead>
        <tr>
            <th>Patient</th>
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
                patients.name AS patient_name,
                doctors.name AS doctor_name
            FROM medical_records
            JOIN patients ON medical_records.patient_id = patients.id
            JOIN doctors ON medical_records.doctor_id = doctors.id
            ORDER BY medical_records.created_at DESC
        ");

        while($r = $records->fetch_assoc()){
            echo "<tr>
                <td>{$r['patient_name']}</td>
                <td>Dr. {$r['doctor_name']}</td>
                <td>{$r['diagnosis']}</td>
                <td>{$r['prescription']}</td>
                <td>{$r['notes']}</td>
                <td>{$r['created_at']}</td>
            </tr>";
        }
        ?>
    </tbody>
</table>

</div>

<?php include 'footer.php'; ?>