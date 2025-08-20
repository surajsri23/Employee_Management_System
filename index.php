<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Employee list</h2>
    <a href="add.php">+ Add Employee</a>
    <table border="1" cellpadding="10">
      <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Salary</th>
      <th>Department</th>
      <th>Join Date</th>
      <th>Created At</th>
      <th>Action</th>
    </tr>
    <?php 
      $result = $conn->query("SELECT * FROM employees");
      while($row=$result->fetch_assoc()){
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['dept']}</td>
        <td>{$row['salary']}</td>
        <td>{$row['join_date']}</td>
        <td><a href ='edit.php? id={$row['id']}'>Edit</a> | <a href ='delete.php? id={$row['id']}'>Delete</a></td>
        </tr>";
      }
    
    ?>


    </table>
    
</body>
</html>