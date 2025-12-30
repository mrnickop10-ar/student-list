<?php
include "db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
$stmt->bind_param("sssi", $name, $email, $course, $id);
$stmt->execute();

header("Location: index.php");
?>
