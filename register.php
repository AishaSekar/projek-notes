<?php 
include "koneksi.php";
session_start();
if (isset($_SESSION['user'])) { header("Location: note_page.php"); exit(); }

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <style>
    /* General Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #1e3a8a, #1e40af);
        color: #fff;
        overflow: hidden;
    }

    .container {
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        text-align: center;
        width: 350px;
    }

    h2 {
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
    }

    .form-group {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .form-input {
        width: 100%;
        padding: 0.8rem;
        border: none;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        font-size: 1rem;
        transition: background 0.3s;
    }

    .form-input:focus {
        outline: none;
        background: rgba(255, 255, 255, 0.3);
    }

    .floating-label {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: #ccc;
        pointer-events: none;
        transition: 0.2s;
    }

    .form-input:focus + .floating-label,
    .form-input:not(:placeholder-shown) + .floating-label {
        top: 5px;
        font-size: 0.75rem;
        color: #fff;
    }

    .show-password {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #fff;
        cursor: pointer;
    }

    .form-button {
        width: 100%;
        padding: 0.8rem;
        background: #3b82f6;
        border: none;
        border-radius: 10px;
        color: white;
        font-size: 1rem;
        cursor: pointer;
        transition: background 0.3s;
    }

    .form-button:hover {
        background: #2563eb;
    }

    .login-link {
        margin-top: 1rem;
        font-size: 0.9rem;
    }

    .login-link a {
        color: #3b82f6;
        text-decoration: none;
    }

    .login-link a:hover {
        text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>Register</h2>
    <form action="" method="post">
      <div class="form-group">
        <input type="email" name="email" class="form-input" placeholder=" " required>
        <label class="floating-label">Email</label>
      </div>
      <div class="form-group">
        <input type="password" name="password" id="password" class="form-input" placeholder=" " minlength="8" required>
        <label class="floating-label">Password</label>
      </div>
      <div class="form-group">
        <input type="password" name="confirm_password" id="confirm_password" class="form-input" placeholder=" " minlength="8" required>
        <label class="floating-label">Confirm Password</label>
      </div>
      <button type="submit" name="submit" class="form-button">Register</button>
    </form>
    <p class="login-link">Already have an account? <a href="login.php">Login</a></p>
  </div>

  <script>
    const form = document.querySelector('form');
    form.addEventListener('submit', (e) => {
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirm_password').value;

      if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match!');
      }
    });
  </script>
</body>
</html>

<?php 
if (isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!'); window.location='register.php';</script>";
        exit();
    }

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!'); window.location='register.php';</script>";
        exit();
    }

    if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_])[A-Za-z\d\W_]{8,}$/', $password)) {
        echo "<script>alert('Password must be at least 8 characters long and contain an uppercase letter, a lowercase letter, a number, and a special character.'); window.location='register.php';</script>";
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $checkEmail = "SELECT email FROM user WHERE email = '$email'";
    $result = mysqli_query($koneksi, $checkEmail);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Email is already registered!'); window.location='register.php';</script>";
        exit();
    }

    $stmt = $koneksi->prepare("INSERT INTO user (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $hashedPassword);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Registration failed!'); window.location='register.php';</script>";
    }
}
?>