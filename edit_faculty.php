<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int)$_POST['id'];

    $stmt = $conn->prepare(
        "UPDATE faculty SET
        faculty_id=?, name=?, email=?, phone=?,
        department=?, designation=?,
        qualification=?, joining_date=?
        WHERE id=?"
    );

    $stmt->bind_param(
        "ssssssssi",
        $_POST['faculty_id'],
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['department'],
        $_POST['designation'],
        $_POST['qualification'],
        $_POST['joining_date'],
        $id
    );

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    }

    echo "Update failed.";

} else {

    $id = (int)($_GET['id'] ?? 0);

    $stmt = $conn->prepare(
        "SELECT * FROM faculty WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $faculty = $result->fetch_assoc();

    if (!$faculty) {
        exit("Faculty record not found.");
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Faculty</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="edit-container">

<h2>Edit Faculty Details</h2>

<form method="POST">

<input type="hidden"
       name="id"
       value="<?php echo $faculty['id']; ?>">

<input type="text" name="faculty_id"
       value="<?php echo htmlspecialchars($faculty['faculty_id']); ?>"
       required>

<input type="text" name="name"
       value="<?php echo htmlspecialchars($faculty['name']); ?>"
       required>

<input type="email" name="email"
       value="<?php echo htmlspecialchars($faculty['email']); ?>"
       required>

<input type="text" name="phone"
       value="<?php echo htmlspecialchars($faculty['phone']); ?>">

<input type="text" name="department"
       value="<?php echo htmlspecialchars($faculty['department']); ?>"
       required>

<input type="text" name="designation"
       value="<?php echo htmlspecialchars($faculty['designation']); ?>"
       required>

<input type="text" name="qualification"
       value="<?php echo htmlspecialchars($faculty['qualification']); ?>">

<input type="date" name="joining_date"
       value="<?php echo htmlspecialchars($faculty['joining_date']); ?>">

<button type="submit">Update Faculty</button>

<a href="index.php">Cancel</a>

</form>

</div>

</body>
</html>