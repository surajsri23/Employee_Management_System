<?php
include 'db.php';

// check if id given in url
if (!isset($_GET['id'])) {
    die("No employee ID provided!");
}

$id = (int) $_GET['id'];

// fetch record
$result = $conn->query("SELECT * FROM employees WHERE id=$id");
if ($result->num_rows == 0) {
    die("Employee not found!");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
</head>
<body>
    <h2>Edit Employee</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        Name: <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required><br><br>
        Email: <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required><br><br>
        Department: <input type="text" name="dept" value="<?php echo htmlspecialchars($row['dept']); ?>"><br><br>
        Salary: <input type="number" step="0.01" name="salary" value="<?php echo $row['salary']; ?>"><br><br>
        Join Date: <input type="date" name="join_date" value="<?php echo $row['join_date']; ?>"><br><br>

        <input type="submit" value="Update Employee">
    </form>
</body>
</html>
