<?php include 'header.php'; ?>

<h3 class="mb-4">Appointments</h3>

<div class="card p-4 bg-white shadow-sm">

<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>ID</th>
            <th>Patient Name</th>
            <th>Doctor Name</th>
            <th>Specialization</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $res = $conn->query("
            SELECT 
                appointments.*,
                patients.name AS patient_name,
                doctors.name AS doctor_name,
                doctors.specialization
            FROM appointments
            JOIN patients ON appointments.patient_id = patients.id
            JOIN doctors ON appointments.doctor_id = doctors.id
            ORDER BY appointments.date DESC
        ");

        while($r = $res->fetch_assoc()){
            echo "<tr>
                <td>{$r['id']}</td>
                <td>{$r['patient_name']}</td>
                <td>Dr. {$r['doctor_name']}</td>
                <td>{$r['specialization']}</td>
                <td>{$r['date']}</td>
                <td>
                    <a href='edit_appointment.php?id={$r['id']}' 
                       class='btn btn-sm btn-primary me-2'>
                        Edit
                    </a>

                    <a href='delete_appointment.php?id={$r['id']}'
                       class='btn btn-sm btn-danger'
                       onclick='return confirm(\"Delete this appointment?\")'>
                        Delete
                    </a>
                </td>
            </tr>";
        }
        ?>
    </tbody>
</table>

</div>

<?php include 'footer.php'; ?>