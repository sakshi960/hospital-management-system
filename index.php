<!DOCTYPE html>
<html>
<head>
<title>Login - Hospital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* BACKGROUND */
body {
    height: 100vh;
    margin: 0;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Segoe UI', sans-serif;
}

/* GLASS CARD */
.login-card {
    backdrop-filter: blur(15px);
    background: rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 40px;
    width: 350px;
    color: white;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}

/* INPUTS */
.form-control {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
}

.form-control::placeholder {
    color: #ddd;
}

.form-control:focus {
    background: rgba(255,255,255,0.3);
    box-shadow: none;
    color: white;
}

/* BUTTON */
.btn-login {
    background: white;
    color: #333;
    border-radius: 10px;
    font-weight: 600;
}

.btn-login:hover {
    background: #eee;
}

/* TITLE */
.login-title {
    text-align: center;
    margin-bottom: 20px;
}
</style>

</head>

<body>

<div class="login-card">

    <h3 class="login-title">Hospital Login</h3>

    <form action="login.php" method="POST">

        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button class="btn btn-login w-100">Login</button>

    </form>

</div>

</body>
</html>