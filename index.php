<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Final Project: Full Stack Development</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <h1>Full Stack Development Project</h1>
    <p>By: Coleby Ludwig</p>
    <p>Date: <?php echo date("F j, Y"); ?></p>

    <form method="POST" action="search.php">
        <label for="last_name">Enter Last Name:</label>
        <input type="text" name="last_name" id="last_name" required>
        <input type="submit" value="Search">
    </form>
</body>
</html>
    <!-- WAS NOT WORKING WHEN I PUT IT IN THE HEAD -->
<script src="scripts/main.js"></script>