<?php

session_start();

include('../db/conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $username = trim($_POST['username']);
  $password = $_POST['password'];

  $stmt = $conn->prepare(
    "SELECT id, password FROM users WHERE username = ?"
  );

  $stmt->bind_param("s", $username);
  $stmt->execute();

  $result = $stmt->get_result();

  if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

      // GUARDAMOS LA SESIÓN
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $username;

      header("Location: ../tasks.php");
      exit;

    } else {

      echo "Contraseña incorrecta";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>
<body>
  <form action="" method="post">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Login</button>
  </form>
</body>
</html>
