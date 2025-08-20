<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = (int) $_POST['id'];
    $name      = $_POST['name'];
    $email     = $_POST['email'];
    $dept      = $_POST['dept'];
    $salary    = $_POST['salary'];
    $join_date = $_POST['join_date'];

    $sql = "UPDATE employees 
            SET name='$name', email='$email', dept='$dept', salary='$salary', join_date='$join_date' 
            WHERE id=$id";

    if ($conn->query($sql)) {
        echo "Employee updated successfully! <a href='index.php'>Go Back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
