<?php 
include 'db.php';

$id = (int) $_GET['id'];  

$sql = "DELETE FROM employees WHERE id=$id";

if ($conn->query($sql)) {
    echo "Employee deleted successfully! <a href='index.php'>Go Back</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
