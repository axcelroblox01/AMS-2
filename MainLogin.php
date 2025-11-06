<?php

session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';


session_unset();

function showError($error) {
  return !empty($error) ? "<p class='error-message' style='color: #a42834;'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
  return $formName === $activeForm ? 'active' : '';
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <link rel="stylesheet" href="Login.css">
</head>
<body>
  <div class="container">
      <div class="form-box <?= isActiveForm('login', $activeForm) ?>" id="login-form">
        <img class="logo" id="logo" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROae-9QwxvsjFG4PD_Spm2ZTPAc7VrJO66jA&s" alt="Morning Breeze Elem. School">
        <h1>Login</h1>
        <?= showError($errors['login']); ?>
        <form action="login&register.php" method="post">
          <input type="text" name="username" placeholder="Username" required>
          <input type="password" name="password" placeholder="Password" required>
          <button type="submit" name="login">Login</button>
          <p><a href="#">Forgot your Password?</a></p>
        </form>
        
      </div>

      
  </div>

  <script src="script.js"></script>
</body>
</html>