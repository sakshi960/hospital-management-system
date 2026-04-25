<?php
session_start();
include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

if($res->num_rows > 0){
    $user = $res->fetch_assoc();

    $_SESSION['role'] = $user['role'];
    $_SESSION['user_id'] = $user['id'];

    // STORE IDS
    if($user['role'] == 'doctor'){
        $_SESSION['doctor_id'] = $user['doctor_id'];
    }

    if($user['role'] == 'patient'){
        $_SESSION['patient_id'] = $user['patient_id'];
    }

    // REDIRECT
    if($user['role'] == 'admin'){
        header("Location: admin_dashboard.php");
    } elseif($user['role'] == 'doctor'){
        header("Location: doctor_dashboard.php");
    } else {
        header("Location: patient_dashboard.php");
    }

}else{
    echo "Invalid Login";
}
?>