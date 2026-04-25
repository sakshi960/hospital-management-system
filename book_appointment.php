<?php
session_start();
include 'header.php';

$patient_id = $_SESSION['patient_id'];
?>

<h3 class="mb-4">Book Appointment</h3>

<form method="POST" class="card p-4 bg-white shadow-sm">

    <select name="doctor_id" class="form-control mb-3" required>
        <option value="">Select Doctor</option>

        <?php
        $docs = $conn->query("SELECT * FROM doctors");

        while($d = $docs->fetch_assoc()){
            echo "<option value='{$d['id']}'>
                    {$d['name']} ({$d['specialization']})
                  </option>";
        }
        ?>
    </select>

    <input type="date" name="date" class="form-control mb-3" required>

    <button name="book" class="btn btn-primary">Book Appointment</button>
</form>

<?php
if(isset($_POST['book'])){
    $conn->query("INSERT INTO appointments(patient_id,doctor_id,date)
    VALUES(
        '$patient_id',
        '$_POST[doctor_id]',
        '$_POST[date]'
    )");

    echo "<div class='alert alert-success mt-3'>Appointment Booked Successfully</div>";
}
?>

<?php include 'footer.php'; ?>