<?php include 'header.php'; ?>

<h3 class="mb-4">Add Patient</h3>

<form method="POST" class="card p-4 bg-white shadow-sm">
    <input type="text" name="name" class="form-control mb-3" placeholder="Patient Name" required>
    
    <input type="number" name="age" class="form-control mb-3" placeholder="Age" required>
    
    <select name="gender" class="form-control mb-3" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
    </select>
    
    <input type="text" name="disease" class="form-control mb-3" placeholder="Disease / Condition" required>

    <button name="save" class="btn btn-primary">Add Patient</button>
</form>

<?php
if(isset($_POST['save'])){
    $conn->query("INSERT INTO patients(name,age,gender,disease)
    VALUES(
        '$_POST[name]',
        '$_POST[age]',
        '$_POST[gender]',
        '$_POST[disease]'
    )");

    echo "<div class='alert alert-success mt-3'>Patient Added Successfully</div>";
}
?>

<?php include 'footer.php'; ?>