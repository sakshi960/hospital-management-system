<?php
include 'header.php';

$id = $_GET['id'];

// Fetch existing appointment
$data = $conn->query("SELECT * FROM appointments WHERE id='$id'")->fetch_assoc();
?>

<h3 class="mb-4">Edit Appointment</h3>

<form method="POST" class="card p-4 bg-white shadow-sm">

    <label class="mb-2">Select Doctor</label>
    <select name="doctor_id" class="form-control mb-3" required>
        <?php
        $docs = $conn->query("SELECT * FROM doctors");

        while($d = $docs->fetch_assoc()){
            $selected = ($d['id'] == $data['doctor_id']) ? "selected" : "";

            echo "<option value='{$d['id']}' $selected>
                    {$d['name']} ({$d['specialization']})
                  </option>";
        }
        ?>
    </select>

    <label class="mb-2">Appointment Date</label>
    <input 
        type="date" 
        name="date" 
        value="<?= $data['date'] ?>" 
        class="form-control mb-3"
        required
    >

    <button name="update" class="btn btn-primary">
        Update Appointment
    </button>

</form>

<?php
if(isset($_POST['update'])){

    $conn->query("UPDATE appointments 
                  SET doctor_id='$_POST[doctor_id]',
                      date='$_POST[date]'
                  WHERE id='$id'");

    echo "<div class='alert alert-success mt-3'>
            Appointment Updated Successfully
          </div>";
}
?>

<?php include 'footer.php'; ?>