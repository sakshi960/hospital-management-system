<?php include 'header.php'; ?>

<h3 class="mb-4">Add Doctor</h3>

<form method="POST" class="card p-4 bg-white shadow-sm">
    <input type="text" name="name" class="form-control mb-3" placeholder="Doctor Name" required>
    
    <input type="text" name="specialization" class="form-control mb-3" placeholder="Specialization" required>

    <button name="save" class="btn btn-primary">Add Doctor</button>
</form>

<?php
if(isset($_POST['save'])){
    $conn->query("INSERT INTO doctors(name,specialization)
    VALUES(
        '$_POST[name]',
        '$_POST[specialization]'
    )");

    echo "<div class='alert alert-success mt-3'>Doctor Added Successfully</div>";
}
?>

<?php include 'footer.php'; ?>