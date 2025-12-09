<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" href="styles/main.css">
    <script src="scripts/main.js"></script>
</head>
<body>
    <h1>Search Results</h1>
    <p><a href="index.php">Return to Home</a></p>

    <?php

    // Database connection
    $conn = new mysqli("localhost", "root", "mysql", "student_directory.");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (isset($_POST['last_name'])) {
        $lastName = $_POST['last_name'];

        // Use prepared statement to call the procedure
        $stmt = $conn->prepare("CALL search_students(?)");
        $stmt->bind_param("s", $lastName);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['first_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['last_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No students found.</p>";
        }

        $stmt->close();
    }

    $conn->close();
    ?>
</body>
</html>
