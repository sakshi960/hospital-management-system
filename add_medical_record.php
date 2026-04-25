<?php
session_start();
include 'header.php';

$doctor_id = $_SESSION['doctor_id'];
?>

<h3 class="mb-4">Add Medical Record</h3>

<form method="POST" class="card p-4 bg-white shadow-sm">

    <label class="mb-2">Select Patient</label>
    <select name="patient_id" class="form-control mb-3" required>
        <option value="">Choose Patient</option>

        <?php
        $patients = $conn->query("SELECT * FROM patients");

        while($p = $patients->fetch_assoc()){
            echo "<option value='{$p['id']}'>{$p['name']}</option>";
        }
        ?>
    </select>

    <textarea name="diagnosis" class="form-control mb-3" rows="3" placeholder="Diagnosis" required></textarea>

    <textarea name="prescription" class="form-control mb-3" rows="3" placeholder="Prescription / Medicines" required></textarea>

    <textarea name="notes" class="form-control mb-3" rows="3" placeholder="Additional Notes"></textarea>

    <button name="save" class="btn btn-primary">
        Save Medical Record
    </button>

</form>

<?php
if(isset($_POST['save'])){

    $conn->query("
        INSERT INTO medical_records(
            patient_id,
            doctor_id,
            diagnosis,
            prescription,
            notes
        )
        VALUES(
            '$_POST[patient_id]',
            '$doctor_id',
            '$_POST[diagnosis]',
            '$_POST[prescription]',
            '$_POST[notes]'
        )
    ");

    echo "<div class='alert alert-success mt-3'>
            Medical Record Saved Successfully
          </div>";
}
?>

<?php include 'footer.php'; ?>