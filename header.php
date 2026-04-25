<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Hospital System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    display:flex;
    min-height:100vh;
    background:#f4f6fb;
    font-family:'Segoe UI',sans-serif;
}

.sidebar{
    width:260px;
    background:linear-gradient(180deg,#667eea,#764ba2);
    color:white;
    padding:20px;
    min-height:100vh;
}

.sidebar a{
    display:block;
    color:rgba(255,255,255,0.85);
    padding:12px;
    border-radius:10px;
    margin-bottom:8px;
    text-decoration:none;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    color:white;
}

.content{
    flex:1;
}

.topbar{
    background:white;
    padding:16px 24px;
    border-bottom:1px solid #eee;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.page-content{
    padding:24px;
}

.card-modern{
    border-radius:16px;
    padding:20px;
    color:white;
}

.gradient-card{
    background:linear-gradient(135deg,#667eea,#764ba2);
}
</style>
</head>

<body>

<div class="sidebar">
    <h4>🏥 HMS</h4>

    <a href="admin_dashboard.php">Dashboard</a>
    <a href="view_patients.php">Patients</a>
    <a href="view_doctors.php">Doctors</a>
    <a href="view_appointments.php">Appointments</a>

    <a href="add_medical_record.php">Add Medical Record</a>
    <a href="view_medical_records.php">Medical Records</a>
    
    <a href="logout.php">Logout</a>
</div>
<div class="content">

<div class="topbar">
    <input 
    type="text" 
    id="globalSearch" 
    class="form-control w-50" 
    placeholder="Search current table..."
>
<div>👤 Admin</div>
</div>

<div class="page-content">