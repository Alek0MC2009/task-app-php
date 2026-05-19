<?php
include('../db/conn.php');
?>
<?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar el formulario
    $username = $_POST['username'];
    $password = $_POST['password'];
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    if (empty($username) || empty($password)) {
      echo "<h1 class='error'>Por favor, completa todos los campos</h1>";
      exit;
    }
    // Primero verificamos q el nombre de usuario no exista
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $safe_username = htmlspecialchars($username);
    if($result->num_rows > 0) {
      echo "<h1 class='error'>El nombre de usuario $safe_username ya existe</h1>";
      exit;
    }
    // Guardamos en la db
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password_hash);
    $stmt->execute();
    // Redirigimos a la pagina de login
    header('Location: login.php');
    exit;

  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register on Task Manager</title>
</head>
<body>
  <h1>Registrate en Task Manager</h1>

  <form action="register.php" method="post">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <input type="submit" value="Register">
  </form>
</body>
</html>
