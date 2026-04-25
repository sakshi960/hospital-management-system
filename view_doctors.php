<?php include 'header.php'; ?>

<h3>Doctors</h3>

<table class="table bg-white">
<tr><th>Name</th><th>Specialization</th></tr>

<?php
$res=$conn->query("SELECT * FROM doctors");
while($r=$res->fetch_assoc()){
echo "<tr>
<td>{$r['name']}</td>
<td>{$r['specialization']}</td>
</tr>";
}
?>
</table>

<?php include 'footer.php'; ?>