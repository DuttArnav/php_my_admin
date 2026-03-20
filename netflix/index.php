<?php
session_start();
// If already logged in, go straight to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NETFLICK - Login</title>
<link rel="stylesheet" href="style.css">
<style>
/* Basic Form Styles inside index.php to match the student vibe */
.auth-box {
    background: #fff;
    border: 2px solid #ccc;
    padding: 30px;
    width: 320px;
    margin: 0 auto;
    text-align: left;
}
.auth-box h2 {
    color: #cc0000;
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 24px;
}
.form-group {
    margin-bottom: 15px;
}
.form-group label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 5px;
    color: #333;
}
.form-group input {
    width: 100%;
    padding: 8px;
    border: 1px solid #aaa;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}
.auth-btn {
    width: 100%;
    background: #cc0000;
    color: #fff;
    border: none;
    padding: 10px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
}
.auth-btn:hover {
    background: #990000;
}
.auth-switch {
    margin-top: 15px;
    font-size: 13px;
    color: #666;
    text-align: center;
}
.auth-switch a {
    color: #cc0000;
    text-decoration: none;
    font-weight: bold;
}
.auth-switch a:hover {
    text-decoration: underline;
}
.auth-error {
    color: red;
    font-size: 13px;
    margin-bottom: 10px;
    font-weight: bold;
    display: none;
}
</style>
</head>
<body>

<div class="hero-bg">
  <div class="hero-logo">NETFLICK</div>
  <p class="hero-subtitle">Unlimited movies, TV shows, and more.</p>

  <!-- LOGIN FORM -->
  <div class="auth-box" id="login-box">
    <h2>Sign In</h2>
    <div class="auth-error" id="login-error"></div>
    <form onsubmit="doLogin(event)">
      <div class="form-group">
        <label>Email</label>
        <input type="email" id="login-email" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" id="login-password" required>
      </div>
      <button type="submit" class="auth-btn">Sign In</button>
    </form>
    <div class="auth-switch">
      New to Netflick? <a href="#" onclick="toggleAuth('register')">Sign up now</a>.
    </div>
  </div>

  <!-- REGISTER FORM -->
  <div class="auth-box" id="register-box" style="display:none;">
    <h2>Register</h2>
    <div class="auth-error" id="register-error"></div>
    <form onsubmit="doRegister(event)">
      <div class="form-group">
        <label>Your Name</label>
        <input type="text" id="reg-name" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" id="reg-email" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" id="reg-password" required>
      </div>
      <button type="submit" class="auth-btn">Sign Up</button>
    </form>
    <div class="auth-switch">
      Already have an account? <a href="#" onclick="toggleAuth('login')">Sign in</a>.
    </div>
  </div>

</div>

<script>
function toggleAuth(type) {
    if (type === 'login') {
        document.getElementById('login-box').style.display = 'block';
        document.getElementById('register-box').style.display = 'none';
    } else {
        document.getElementById('login-box').style.display = 'none';
        document.getElementById('register-box').style.display = 'block';
    }
}

function doLogin(e) {
    e.preventDefault();
    var email = document.getElementById('login-email').value;
    var pass  = document.getElementById('login-password').value;
    var errBox = document.getElementById('login-error');
    
    errBox.style.display = 'none';

    fetch('api.php?action=login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email: email, password: pass })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            window.location.href = 'dashboard.php';
        } else {
            errBox.textContent = data.error;
            errBox.style.display = 'block';
        }
    });
}

function doRegister(e) {
    e.preventDefault();
    var name  = document.getElementById('reg-name').value;
    var email = document.getElementById('reg-email').value;
    var pass  = document.getElementById('reg-password').value;
    var errBox = document.getElementById('register-error');
    
    errBox.style.display = 'none';

    fetch('api.php?action=register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name: name, email: email, password: pass })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            window.location.href = 'dashboard.php';
        } else {
            errBox.textContent = data.error;
            errBox.style.display = 'block';
        }
    });
}
</script>

</body>
</html>
