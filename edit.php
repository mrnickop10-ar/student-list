<?php
include "db.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>
<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $data['id']; ?>">
    Name: <input type="text" name="name" value="<?= $data['name']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= $data['email']; ?>" required><br><br>
    Course: <input type="text" name="course" value="<?= $data['course']; ?>" required><br><br>
    <button type="submit">Update</button>
</form>

</body>
</html>
