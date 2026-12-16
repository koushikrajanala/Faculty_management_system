<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $faculty_id = trim($_POST['faculty_id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $department = trim($_POST['department']);
    $designation = trim($_POST['designation']);
    $qualification = trim($_POST['qualification']);
    $joining_date = $_POST['joining_date'];

    $stmt = $conn->prepare(
        "INSERT INTO faculty
        (faculty_id, name, email, phone,
         department, designation, qualification, joining_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssssss",
        $faculty_id,
        $name,
        $email,
        $phone,
        $department,
        $designation,
        $qualification,
        $joining_date
    );

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
}

?>