<?php
require('../db/conn.php');
function createTask($title, $description, $deadline) { // Los demas parametros los introducimos nosotros mediante código

  if (empty($title) || empty($description) || empty($deadline)) {
    // Enviamos error para que el usuario rellene los campos
    echo "<p class='error'>Por favor, rellena todos los campos</p>";
    return false;
  }
  global $conn;
  $stmt = $conn->prepare("INSERT INTO tasks (title, description, deadline, user_id) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("sssi", $title, $description, $deadline, $_SESSION['user_id']);
  $stmt->execute();

  return $stmt->affected_rows > 0;
}
