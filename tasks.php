<?php
session_start();
include('db/conn.php');

if (!isset($_SESSION['user_id'])) {

  header("Location: login.php");
  exit;
}
$usuario = htmlspecialchars($_SESSION['username']);


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - <?= $usuario ?></title>
  <style>
    .error {
      color: red;
    }
  </style>
</head>
<body>
  <h1>👋 Bienvenid@, <?= $usuario?></h1>
  <div>
    <button onclick="document.getElementById('createTaskModal').showModal()">Crear tarea</button>
  </div>

<!-- Modales para crear y editar tareas-->
 <dialog id="createTaskModal">
  <h1>Crear tarea</h1>
  <form method="POST" action="/test-app/tasks/create_task.php">
    <input type="text" name="title" placeholder="Título" required>
    <textarea name="description" placeholder="Descripción" required></textarea>
    <input type="date" name="deadline" required>
    <button type="submit">Crear</button>
  </form>
 </dialog>
</body>
</html>
