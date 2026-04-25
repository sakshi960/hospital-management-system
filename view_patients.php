<?php include 'header.php'; ?>

<h3>Patients</h3>

<table class="table bg-white">
<tr><th>Name</th><th>Age</th><th>Gender</th><th>Disease</th></tr>

<?php
$res=$conn->query("SELECT * FROM patients");
while($r=$res->fetch_assoc()){
echo "<tr>
<td>{$r['name']}</td>
<td>{$r['age']}</td>
<td>{$r['gender']}</td>
<td>{$r['disease']}</td>
</tr>";
}
?>
</table>

<?php include 'footer.php'; ?>