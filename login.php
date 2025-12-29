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
  <title>Login</title>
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
        background: #1e3a8a;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        text-align: center;
        width: 350px;
    }

    h2 {
        margin-bottom: 1rem;
    }

    .form-group {
        position: relative;
        margin-bottom: 1rem;
    }

    .form-input {
        width: 100%;
        padding: 0.8rem;
        border: none;
        border-radius: 10px;
        background: #f3f4f6;
        color: #333;
    }

    .floating-label {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: #999;
        pointer-events: none;
        transition: 0.2s;
    }

    .form-input:focus + .floating-label,
    .form-input:not(:placeholder-shown) + .floating-label {
        top: 5px;
        font-size: 0.75rem;
        color: #2563eb;
    }

    .show-password {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #2563eb;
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
    }

    .form-button:hover {
        background: #2563eb;
    }

    .register-link {
        margin-top: 1rem;
        font-size: 0.9rem;
    }

    .register-link a {
        color: #3b82f6;
        text-decoration: none;
    }

    .register-link a:hover {
        text-decoration: underline;
    }
  </style>
</head>

<body>
  <img src="gambar/background_login.jpg" alt="" class="bg">
  <div class="container">
    <h2>Login</h2>
    <form action="" method="post">
      <div class="form-group">
        <input type="email" name="email" class="form-input" placeholder=" " required>
        <label class="floating-label">Email</label>
      </div>
      <div class="form-group">
        <input type="password" name="password" id="password" class="form-input" placeholder=" " minlength="8" required>
        <label class="floating-label">Password</label>
        <button type="button" class="show-password" onclick="togglePassword()">Show</button>
      </div>
      <button type="submit" name="submit" class="form-button">Login</button>
    </form>
    <p class="register-link">Don't Have an Account Yet? <a href="register.php">Register</a></p>
  </div>

  <script>
    function togglePassword() {
      const passwordField = document.getElementById("password");
      const showPasswordButton = document.querySelector(".show-password");
      if (passwordField.type === "password") {
        passwordField.type = "text";
        showPasswordButton.textContent = "Hide";
      } else {
        passwordField.type = "password";
        showPasswordButton.textContent = "Show";
      } 
    }
  </script>
</body>
</html>

<?php 
if (isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!'); window.location='login.php';</script>";
        exit();
    }

    $stmt = $koneksi->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $data = $result->fetch_assoc();
        $dbHashedPassword = $data['password'];
        $dbUserId = $data['id'];
        $dblevel = $data['level'];

        if (password_verify($password, $dbHashedPassword)) {
            $_SESSION['user'] = $email;
            $_SESSION['id'] = $dbUserId;
            $_SESSION['level'] = $dblevel;

            header("Location: note_page.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password!'); window.location='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('User not found!'); window.location='login.php';</script>";
        exit();
    }
}
?>
