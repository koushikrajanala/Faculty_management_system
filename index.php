<?php
include 'db.php';

$result = $conn->query(
    "SELECT * FROM faculty ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Faculty Management System</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
    <h2>FMS</h2>

    <p>Faculty Management</p>

    <a href="index.php">Dashboard</a>
    <a href="#faculty-list">Faculty Records</a>
    <a href="#add-faculty">Add Faculty</a>
</div>

<div class="main">

    <header>
        <h1>Faculty Management System</h1>
        <p>Manage Faculty Information</p>
    </header>

    <div class="dashboard">

        <div class="card">
            <h3>Total Faculty</h3>
            <h2><?php echo $result->num_rows; ?></h2>
        </div>

        <div class="card">
            <h3>Departments</h3>
            <h2>Academic</h2>
        </div>

    </div>

    <section id="add-faculty">

        <h2>Add New Faculty</h2>

        <form action="add_faculty.php"
              method="POST"
              onsubmit="return validateForm()">

            <div class="form-grid">

                <input type="text"
                       name="faculty_id"
                       placeholder="Faculty ID"
                       required>

                <input type="text"
                       name="name"
                       id="name"
                       placeholder="Faculty Name"
                       required>

                <input type="email"
                       name="email"
                       id="email"
                       placeholder="Email Address"
                       required>

                <input type="text"
                       name="phone"
                       id="phone"
                       placeholder="Phone Number"
                       required>

                <select name="department" required>
                    <option value="">Select Department</option>
                    <option>CSE</option>
                    <option>ECE</option>
                    <option>EEE</option>
                    <option>Mechanical</option>
                    <option>Civil</option>
                    <option>IT</option>
                </select>

                <select name="designation" required>
                    <option value="">Select Designation</option>
                    <option>Professor</option>
                    <option>Associate Professor</option>
                    <option>Assistant Professor</option>
                    <option>Lecturer</option>
                </select>

                <input type="text"
                       name="qualification"
                       placeholder="Qualification">

                <input type="date"
                       name="joining_date"
                       required>

            </div>

            <button type="submit">
                Add Faculty
            </button>

        </form>

    </section>

    <section id="faculty-list">

        <h2>Faculty Records</h2>

        <input type="text"
               id="search"
               placeholder="Search Faculty..."
               onkeyup="searchFaculty()">

        <div class="table-container">

            <table id="facultyTable">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Faculty ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = $result->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo $row['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['faculty_id']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['phone']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['department']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['designation']); ?>
                        </td>

                        <td>

                            <a class="edit"
                               href="edit_faculty.php?id=<?php echo $row['id']; ?>">
                               Edit
                            </a>

                            <a class="delete"
                               href="delete_faculty.php?id=<?php echo $row['id']; ?>"
                               onclick="return confirm('Are you sure you want to delete this record?')">
                               Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

<script src="script.js"></script>

</body>
</html>